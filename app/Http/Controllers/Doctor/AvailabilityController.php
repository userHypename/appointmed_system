<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    private function getDoctor()
    {
        return Auth::user()->doctor;
    }

    public function index()
    {
        $doctor = $this->getDoctor();

        $availabilities = $doctor->availabilities()
                                 ->orderBy('available_date', 'desc')
                                 ->orderBy('start_time', 'asc')
                                 ->paginate(10);

        $upcomingCount = $doctor->availabilities()
                                ->whereDate('available_date', '>', today())
                                ->count();

        $todayCount    = $doctor->availabilities()
                                ->whereDate('available_date', today())
                                ->count();

        $pastCount     = $doctor->availabilities()
                                ->whereDate('available_date', '<', today())
                                ->count();

        return view('doctor.availabilities.index', compact(
            'doctor',
            'availabilities',
            'upcomingCount',
            'todayCount',
            'pastCount',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'available_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'     => ['required', 'date_format:H:i'],
            'end_time'       => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'end_time.after' => 'End time must be after start time.',
            'available_date.after_or_equal' => 'Cannot create slots in the past.',
        ]);

        $doctor = $this->getDoctor();
        
        try {
            $availability = $doctor->availabilities()->create([
                'available_date' => $request->available_date,
                'start_time'     => $request->start_time,
                'end_time'       => $request->end_time,
            ]);
            
            // Calculate duration for success message
            $start = Carbon::parse($request->start_time);
            $end = Carbon::parse($request->end_time);
            $duration = $start->diffInMinutes($end);
            $durationLabel = $this->formatDuration($duration);
            
            return redirect()->route('doctor.availabilities.index')
                             ->with('success', "Time slot added successfully! ({$durationLabel})");
                             
        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = $e->getMessage();
            
            // Map trigger errors to user-friendly messages
            if (strpos($errorMessage, 'SLOT_OVERLAP_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => '⏰ This time slot overlaps with an existing slot. Please choose a different time.',
                    ]);
            }
            
            if (strpos($errorMessage, 'PAST_SLOT_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'available_date' => '📅 Cannot create slots in the past. Please select a future date.',
                    ]);
            }
            
            if (strpos($errorMessage, 'DURATION_TOO_SHORT_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'end_time' => '⏱️ Slot duration must be at least 15 minutes.',
                    ]);
            }
            
            if (strpos($errorMessage, 'DURATION_TOO_LONG_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'end_time' => '⏱️ Slot duration cannot exceed 8 hours.',
                    ]);
            }
            
            // Log unexpected errors
            \Log::error('Slot creation failed: ' . $errorMessage);
            
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Unable to create time slot. Please try again.',
                ]);
        }
    }

    public function update(Request $request, Availability $availability)
    {
        abort_if($availability->doctor_id !== $this->getDoctor()->id, 403);

        $request->validate([
            'available_date' => ['required', 'date'],
            'start_time'     => ['required', 'date_format:H:i'],
            'end_time'       => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'end_time.after' => 'End time must be after start time.',
        ]);

        $doctor = $this->getDoctor();
        
        // Check if slot has existing bookings
        $hasBookings = \App\Models\Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $availability->available_date)
            ->whereTime('appointment_time', $availability->start_time)
            ->whereNotIn('status', ['cancelled'])
            ->exists();
            
        if ($hasBookings) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => '❌ This slot cannot be modified because it has existing bookings. Please delete and create a new slot instead.',
                ]);
        }
        
        try {
            $availability->update([
                'available_date' => $request->available_date,
                'start_time'     => $request->start_time,
                'end_time'       => $request->end_time,
            ]);
            
            // Calculate duration for success message
            $start = Carbon::parse($request->start_time);
            $end = Carbon::parse($request->end_time);
            $duration = $start->diffInMinutes($end);
            $durationLabel = $this->formatDuration($duration);
            
            return redirect()->route('doctor.availabilities.index')
                             ->with('success', "Time slot updated successfully! ({$durationLabel})");
                             
        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = $e->getMessage();
            
            if (strpos($errorMessage, 'SLOT_OVERLAP_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => '⏰ This time slot overlaps with an existing slot. Please choose a different time.',
                    ]);
            }
            
            if (strpos($errorMessage, 'PAST_SLOT_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'available_date' => '📅 Cannot move slot to a past date.',
                    ]);
            }
            
            if (strpos($errorMessage, 'DURATION_TOO_SHORT_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'end_time' => '⏱️ Slot duration must be at least 15 minutes.',
                    ]);
            }
            
            if (strpos($errorMessage, 'DURATION_TOO_LONG_ERROR') !== false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'end_time' => '⏱️ Slot duration cannot exceed 8 hours.',
                    ]);
            }
            
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Unable to update time slot. Please try again.',
                ]);
        }
    }

    public function destroy(Availability $availability)
    {
        abort_if($availability->doctor_id !== $this->getDoctor()->id, 403);
        
        try {
            $availability->delete();
            
            return redirect()->route('doctor.availabilities.index')
                             ->with('success', 'Time slot deleted successfully.');
                             
        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = $e->getMessage();
            
            if (strpos($errorMessage, 'SLOT_HAS_BOOKINGS_ERROR') !== false) {
                return back()->with('error', '❌ This slot cannot be deleted because it has existing appointments. Please cancel the appointments first.');
            }
            
            return back()->with('error', 'Unable to delete time slot. Please try again.');
        }
    }
    
    private function formatDuration($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        if ($hours > 0 && $mins > 0) {
            return $hours . 'h ' . $mins . 'm';
        } elseif ($hours > 0) {
            return $hours . ' hour' . ($hours > 1 ? 's' : '');
        } else {
            return $mins . ' minute' . ($mins > 1 ? 's' : '');
        }
    }
}