<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-0 text-primary fs-3">Appointment Details</h5>
                <small class="text-muted">Viewing appointment #{{ $appointment->id }}</small>
            </div>
            <a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Appointments
            </a>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">
        
        {{-- Appointment Info Card --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-calendar-check me-2 text-primary"></i> Appointment Information
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Appointment Date</label>
                                <p class="fw-medium mb-0">{{ $appointment->appointment_date->format('l, d F Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Time Slot</label>
                                <p class="fw-medium mb-0">
                                    {{ $startTime->format('h:i A') }} - {{ $endTime->format('h:i A') }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Status</label>
                                @php
                                    $statusClass = [
                                        'pending' => 'warning',
                                        'confirmed' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger',
                                        'rescheduled' => 'info',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusClass[$appointment->status] ?? 'secondary' }} rounded-pill px-3 py-2">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Booked On</label>
                                <p class="fw-medium mb-0">{{ $appointment->created_at->format('l, d F Y h:i A') }}</p>
                            </div>
                        </div>
                        @if($appointment->notes)
                        <div class="col-12">
                            <div class="info-group">
                                <label class="text-muted small text-uppercase fw-semibold mb-1">Patient Notes</label>
                                <p class="mb-0">{{ $appointment->notes }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Patient Information Card --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-circle me-2 text-primary"></i> Patient Information
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($appointment->patient)
                        <div class="d-flex align-items-start gap-4 mb-4">
                            <div class="patient-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 64px; height: 64px; font-size: 1.5rem; font-weight: 600;">
                                {{ strtoupper(substr($appointment->patient->first_name ?? 'P', 0, 1)) }}{{ strtoupper(substr($appointment->patient->last_name ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <h5 class="mb-1">{{ $appointment->patient->first_name ?? 'N/A' }} {{ $appointment->patient->last_name ?? '' }}</h5>
                                <p class="text-muted mb-2">{{ $appointment->patient->gender ?? 'Not specified' }} 
                                    @if($appointment->patient->age) | {{ $appointment->patient->age }} years old @endif
                                </p>
                                @if($appointment->patient->user && $appointment->patient->user->contact)
                                    <p class="mb-1"><i class="bi bi-telephone me-2"></i> {{ $appointment->patient->user->contact->contact_number ?? 'N/A' }}</p>
                                @endif
                                @if($appointment->patient->user)
                                    <p class="mb-0"><i class="bi bi-envelope me-2"></i> {{ $appointment->patient->user->email ?? 'N/A' }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded-3">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1">Blood Type</label>
                                    <p class="fw-medium mb-0">{{ $appointment->patient->blood_type ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded-3">
                                    <label class="text-muted small text-uppercase fw-semibold mb-1">Contact Person</label>
                                    <p class="fw-medium mb-0">{{ $appointment->patient->emergency_contact_name ?? 'N/A' }}</p>
                                    <small class="text-muted">{{ $appointment->patient->emergency_contact_number ?? '' }}</small>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-person-x fs-1 d-block mb-2 opacity-25"></i>
                            <p>Patient information not available</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Medical Record Card --}}
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-medical me-2 text-primary"></i> Medical Record
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($appointment->medicalRecord)
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="mb-1"><strong>Diagnosis:</strong> {{ $appointment->medicalRecord->diagnosis ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Treatment:</strong> {{ $appointment->medicalRecord->treatment ?? 'N/A' }}</p>
                                @if($appointment->medicalRecord->prescription)
                                    <p class="mb-1"><strong>Prescription:</strong> {{ $appointment->medicalRecord->prescription }}</p>
                                @endif
                            </div>
                            <a href="{{ route('doctor.medical-records.show', $appointment->medicalRecord) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="bi bi-eye me-1"></i> View Full Record
                            </a>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-file-earmark-text fs-1 d-block mb-2 opacity-25"></i>
                            <p class="mb-2">No medical record created yet.</p>
                            <a href="{{ route('doctor.medical-records.create', ['appointment_id' => $appointment->id]) }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-plus-lg me-1"></i> Create Medical Record
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            
            {{-- Update Status Card --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-arrow-repeat me-2 text-primary"></i> Update Status
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if(in_array($appointment->status, ['completed', 'cancelled']))
                        <div class="text-center py-3">
                            <i class="bi bi-lock-fill fs-1 d-block mb-2 text-muted opacity-25"></i>
                            <p class="mb-0">This appointment is <strong>{{ $appointment->status }}</strong> and cannot be modified.</p>
                        </div>
                    @elseif(empty($availableStatuses))
                        <div class="text-center py-3">
                            <i class="bi bi-info-circle fs-1 d-block mb-2 text-muted opacity-25"></i>
                            <p class="mb-0">No status updates available at this time.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('doctor.appointments.status', $appointment) }}">
                            @csrf
                            @method('PATCH')
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Change Status To</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select status...</option>
                                    @foreach($availableStatuses as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">
                                <i class="bi bi-check-lg me-1"></i> Update Status
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Timeline Card --}}
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i> Appointment Timeline
                    </h6>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                <i class="bi bi-check-lg text-white small"></i>
                            </div>
                            <div>
                                <strong>Booked</strong>
                                <small class="d-block text-muted">{{ $appointment->created_at->format('d M Y, h:i A') }}</small>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-{{ in_array($appointment->status, ['pending', 'confirmed', 'completed']) ? 'success' : 'secondary' }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                <i class="bi {{ in_array($appointment->status, ['pending', 'confirmed', 'completed']) ? 'bi-check-lg' : 'bi-hourglass' }} text-white small"></i>
                            </div>
                            <div>
                                <strong>Pending Confirmation</strong>
                                <small class="d-block text-muted">Awaiting doctor's response</small>
                            </div>
                        </li>
                        @if($appointment->status == 'confirmed' || $appointment->status == 'completed')
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-{{ $appointment->status == 'completed' ? 'success' : 'primary' }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                <i class="bi bi-check-lg text-white small"></i>
                            </div>
                            <div>
                                <strong>Confirmed</strong>
                                <small class="d-block text-muted">Doctor approved the appointment</small>
                            </div>
                        </li>
                        @endif
                        @if($appointment->status == 'completed')
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                <i class="bi bi-check-all text-white small"></i>
                            </div>
                            <div>
                                <strong>Completed</strong>
                                <small class="d-block text-muted">Appointment finished</small>
                            </div>
                        </li>
                        @endif
                        @if($appointment->status == 'cancelled')
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                <i class="bi bi-x-lg text-white small"></i>
                            </div>
                            <div>
                                <strong>Cancelled</strong>
                                <small class="d-block text-muted">Appointment was cancelled</small>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>