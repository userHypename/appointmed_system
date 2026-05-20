<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the appointments.
     */
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;
        
        $query = Appointment::with(['patient.user', 'service'])
            ->where('doctor_id', $doctor->id);
        
        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Apply date filter
        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')
                              ->orderBy('appointment_time', 'asc')
                              ->paginate(10);
        
        // Stats
        $totalToday = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', today())
            ->count();
            
        $totalUpcoming = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();
            
        $totalCompleted = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'completed')
            ->count();
        
        return view('doctor.appointments.index', compact(
            'appointments', 
            'totalToday', 
            'totalUpcoming', 
            'totalCompleted'
        ));
    }
    
    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        // Verify the appointment belongs to the logged-in doctor
        $doctor = Auth::user()->doctor;
        
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'Unauthorized access to this appointment.');
        }
        
        // Load all necessary relationships
        $appointment->load([
            'patient.user',
            'patient.medicalRecords',
            'doctor.user',
            'service',
            'medicalRecord'
        ]);
        
        // Calculate end time from availability
        $endTime = null;
        $availability = \App\Models\Availability::where('doctor_id', $appointment->doctor_id)
            ->whereDate('available_date', $appointment->appointment_date)
            ->first();
            
        if ($availability) {
            $endTime = Carbon::parse($availability->end_time);
        } else {
            // Default end time (1 hour after start)
            $endTime = Carbon::parse($appointment->appointment_time)->addHour();
        }
        
        $startTime = Carbon::parse($appointment->appointment_time);
        $isPastDate = Carbon::parse($appointment->appointment_date)->isPast();
        $isToday = Carbon::parse($appointment->appointment_date)->isToday();
        
        // Determine available statuses for update
        $availableStatuses = [];
        switch($appointment->status) {
            case 'pending':
                $availableStatuses = ['confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];
                break;
            case 'confirmed':
                if ($isPastDate || $isToday) {
                    $availableStatuses['completed'] = 'Completed';
                }
                $availableStatuses['cancelled'] = 'Cancelled';
                $availableStatuses['rescheduled'] = 'Rescheduled';
                break;
            default:
                $availableStatuses = [];
        }
        
        return view('doctor.appointments.show', compact(
            'appointment', 
            'endTime', 
            'startTime',
            'isPastDate',
            'isToday',
            'availableStatuses'
        ));
    }
    
    /**
     * Update appointment status.
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;
        
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403);
        }
        
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed,rescheduled'
        ]);
        
        $oldStatus = $appointment->status;
        $appointment->update(['status' => $request->status]);
        
        // Create notification for patient
        \App\Models\Notification::create([
            'user_id' => $appointment->patient->user_id,
            'message' => "Your appointment with Dr. {$doctor->first_name} {$doctor->last_name} on " .
                         $appointment->appointment_date->format('d M Y') . " has been {$request->status}.",
            'type' => 'appointment',
            'status' => 'unread',
        ]);
        
        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }
}