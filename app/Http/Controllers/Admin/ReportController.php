<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Appointment Summary with proper joins (not using view)
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->take(100)
            ->get()
            ->map(function ($appointment) {
                return (object)[
                    'id' => $appointment->id,
                    'patient_first_name' => $appointment->patient->first_name ?? 'N/A',
                    'patient_last_name' => $appointment->patient->last_name ?? '',
                    'doctor_first_name' => $appointment->doctor->first_name ?? 'N/A',
                    'doctor_last_name' => $appointment->doctor->last_name ?? '',
                    'appointment_date' => $appointment->appointment_date,
                    'appointment_time' => $appointment->appointment_time,
                    'status' => $appointment->status,
                    'created_at' => $appointment->created_at,
                ];
            });

        // Totals
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();
        $rescheduledAppointments = Appointment::where('status', 'rescheduled')->count();
        
        // Doctor Performance
        $doctorPerformance = Doctor::withCount([
                'appointments as total_appointments',
                'appointments as completed_appointments' => function ($query) {
                    $query->where('status', 'completed');
                },
                'appointments as cancelled_appointments' => function ($query) {
                    $query->where('status', 'cancelled');
                },
                'appointments as pending_appointments' => function ($query) {
                    $query->where('status', 'pending');
                }
            ])
            ->orderBy('total_appointments', 'desc')
            ->take(50)
            ->get();
        
        // Patient Visit History
        $patientVisits = Patient::withCount('appointments as total_visits')
            ->withMax('appointments as last_visit_date', 'appointment_date')
            ->orderBy('total_visits', 'desc')
            ->take(50)
            ->get()
            ->map(function ($patient) {
                return (object)[
                    'id' => $patient->id,
                    'first_name' => $patient->first_name,
                    'last_name' => $patient->last_name,
                    'total_visits' => $patient->total_visits,
                    'last_visit' => $patient->last_visit_date,
                ];
            });
        
        $totalDoctors = Doctor::count();
        $totalPatients = Patient::count();
        
        return view('admin.reports.index', compact(
            'appointments',
            'totalAppointments',
            'completedAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments',
            'rescheduledAppointments',
            'doctorPerformance',
            'patientVisits',
            'totalDoctors',
            'totalPatients'
        ));
    }
}