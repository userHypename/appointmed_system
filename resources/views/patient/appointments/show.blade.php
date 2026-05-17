<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="appt-page-title mb-0">Appointment Details</h5>
                <small class="appt-page-sub">Viewing appointment #{{ $appointment->id }}</small>
            </div>
            <a href="{{ route('patient.appointments.index') }}" class="appt-back-btn">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </x-slot>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">

    @php
        $statusStyles = [
            'pending'     => ['bg' => '#fff8e6', 'color' => '#b47800', 'border' => '#ee9b00'],
            'confirmed'   => ['bg' => '#e0f4f4', 'color' => '#0a9396', 'border' => '#0a9396'],
            'completed'   => ['bg' => '#d8f3dc', 'color' => '#2d6a4f', 'border' => '#2d6a4f'],
            'cancelled'   => ['bg' => '#fdecea', 'color' => '#e63946', 'border' => '#e63946'],
            'rescheduled' => ['bg' => '#f3e8ff', 'color' => '#7c3aed', 'border' => '#7c3aed'],
        ];
        $statusIcons = [
            'pending'     => 'bi-clock-fill',
            'confirmed'   => 'bi-check-circle',
            'completed'   => 'bi-check-circle-fill',
            'cancelled'   => 'bi-x-circle-fill',
            'rescheduled' => 'bi-arrow-repeat',
        ];

        $style     = $statusStyles[$appointment->status] ?? ['bg' => '#f0f4f8', 'color' => '#4a5568', 'border' => '#dde3ec'];
        $startTime = \Carbon\Carbon::parse($appointment->appointment_time);

        $availability = \App\Models\Availability::where('doctor_id', $appointment->doctor_id)
            ->whereDate('available_date', $appointment->appointment_date)
            ->whereTime('start_time', $startTime->format('H:i:s'))
            ->first();

        $endTime  = $availability ? \Carbon\Carbon::parse($availability->end_time) : $startTime->copy()->addHour();
        $duration = $startTime->diffInMinutes($endTime);

        $hours = floor($duration / 60);
        $mins  = $duration % 60;
        if ($hours > 0 && $mins > 0)   $durationLabel = $hours . 'h ' . $mins . 'm';
        elseif ($hours > 0)             $durationLabel = $hours . ' hour' . ($hours > 1 ? 's' : '');
        else                            $durationLabel = $mins . ' minute' . ($mins > 1 ? 's' : '');
    @endphp

    <style>
        :root {
            --teal: #0a9396;
            --teal-light: #e0f4f4;
            --navy: #0d2136;
            --slate: #4a5568;
            --mist: #f0f4f8;
            --border: #dde3ec;
            --white: #ffffff;
            --danger: #e63946;
            --danger-light: #fdecea;
            --success: #2d6a4f;
            --success-light: #d8f3dc;
            --accent: #ee9b00;
            --accent-light: #fff8e6;
            --purple: #7c3aed;
            --purple-light: #f3e8ff;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 24px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.04);
        }

        body { font-family: 'DM Sans', sans-serif; }

        .appt-page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            color: var(--navy);
            letter-spacing: -0.01em;
        }
        .appt-page-sub { color: var(--slate); font-size: 0.82rem; }

        .appt-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--slate);
            text-decoration: none;
            border: 1.5px solid var(--border);
            border-radius: 50px;
            padding: 6px 16px;
            background: var(--white);
            transition: all 0.18s;
        }
        .appt-back-btn:hover { color: var(--teal); border-color: var(--teal); background: var(--teal-light); }

        /* ── Layout ── */
        .detail-layout { display: grid; grid-template-columns: 1fr 320px; gap: 20px; align-items: start; }
        @media (max-width: 860px) { .detail-layout { grid-template-columns: 1fr; } }

        /* ── Status Hero ── */
        .status-hero {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 20px;
        }
        .status-hero-bar {
            height: 5px;
            background: {{ $style['border'] }};
        }
        .status-hero-body {
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        .status-icon-wrap {
            width: 52px; height: 52px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            background: {{ $style['bg'] }};
            color: {{ $style['color'] }};
            flex-shrink: 0;
        }
        .status-label { font-size: 0.7rem; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; }
        .status-value {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: {{ $style['color'] }};
        }

        .status-meta { display: flex; gap: 32px; flex-wrap: wrap; }
        .meta-item { display: flex; flex-direction: column; gap: 2px; }
        .meta-label { font-size: 0.68rem; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; }
        .meta-value { font-size: 0.9rem; font-weight: 600; color: var(--navy); }
        .meta-sub { font-size: 0.72rem; color: #aaa; }

        .btn-cancel-danger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--danger-light);
            color: var(--danger);
            border: 1.5px solid var(--danger);
            border-radius: var(--radius-sm);
            padding: 8px 18px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s;
        }
        .btn-cancel-danger:hover { background: var(--danger); color: #fff; }

        /* ── Detail Card ── */
        .detail-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 20px;
        }
        .detail-card-header {
            padding: 16px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--mist);
        }
        .detail-card-header-icon {
            width: 32px; height: 32px;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
        }
        .detail-card-header h6 {
            font-family: 'DM Serif Display', serif;
            font-size: 1rem;
            color: var(--navy);
            margin: 0;
        }
        .detail-card-body { padding: 20px 22px; }

        /* Doctor section */
        .doc-avatar-lg {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: var(--teal);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 1.1rem;
            flex-shrink: 0;
        }
        .doc-name-lg {
            font-family: 'DM Serif Display', serif;
            font-size: 1.05rem;
            color: var(--navy);
        }
        .specialty-badge {
            display: inline-flex;
            align-items: center;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
            background: var(--teal-light);
            color: var(--teal);
            margin-top: 4px;
        }

        /* Info rows */
        .info-row-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
        .info-row {
            background: var(--mist);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
        }
        .info-row .ir-label { font-size: 0.68rem; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px; }
        .info-row .ir-value { font-size: 0.85rem; font-weight: 500; color: var(--navy); }

        /* Detail blocks */
        .detail-block {
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            border-left: 3px solid;
            background: var(--mist);
            margin-bottom: 12px;
        }
        .detail-block:last-child { margin-bottom: 0; }
        .detail-block .db-label { font-size: 0.68rem; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px; }
        .detail-block .db-value { font-size: 0.85rem; color: var(--navy); line-height: 1.5; }
        .detail-block .db-empty { font-size: 0.82rem; color: #bbb; font-style: italic; }

        /* Price tag */
        .price-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
            background: var(--success-light);
            color: var(--success);
            margin-top: 8px;
        }

        /* ── Sidebar ── */
        .sidebar-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            position: sticky;
            top: 20px;
        }
        .sidebar-header {
            background: var(--navy);
            padding: 16px 20px;
        }
        .sidebar-header h6 {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            font-size: 0.95rem;
            margin: 0;
        }
        .sidebar-header span { color: rgba(255,255,255,0.45); font-size: 0.72rem; }
        .sidebar-body { padding: 0; }

        .timeline-item {
            display: flex;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--mist);
            position: relative;
        }
        .timeline-item:last-child { border-bottom: none; }
        .timeline-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            margin-top: 4px;
            flex-shrink: 0;
        }
        .timeline-dot.done { background: var(--success); }
        .timeline-dot.current { background: var(--teal); box-shadow: 0 0 0 3px var(--teal-light); }
        .timeline-dot.pending { background: var(--border); }
        .timeline-label { font-size: 0.8rem; font-weight: 500; color: var(--navy); }
        .timeline-sub { font-size: 0.72rem; color: #aaa; margin-top: 1px; }

        /* ── Medical Record ── */
        .record-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-top: 20px;
        }
        .record-header {
            background: linear-gradient(135deg, var(--success) 0%, #1a5c3a 100%);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .record-header h6 { font-family: 'DM Serif Display', serif; color: #fff; font-size: 1rem; margin: 0; }
        .record-header span { color: rgba(255,255,255,0.6); font-size: 0.75rem; }
        .record-body { padding: 20px 22px; }
        .record-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 600px) { .record-grid { grid-template-columns: 1fr; } }

        .no-record-box {
            background: var(--mist);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            color: #aaa;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
        }
    </style>

    {{-- ── Status Hero ── --}}
    <div class="status-hero">
        <div class="status-hero-bar"></div>
        <div class="status-hero-body">
            <div style="display:flex; align-items:center; gap:14px;">
                <div class="status-icon-wrap">
                    <i class="bi {{ $statusIcons[$appointment->status] ?? 'bi-circle' }}"></i>
                </div>
                <div>
                    <div class="status-label">Appointment Status</div>
                    <div class="status-value">{{ ucfirst($appointment->status) }}</div>
                </div>
            </div>

            <div class="status-meta">
                <div class="meta-item">
                    <span class="meta-label">Date</span>
                    <span class="meta-value">{{ $appointment->appointment_date->format('d M Y') }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Time</span>
                    <span class="meta-value">{{ $startTime->format('h:i A') }} – {{ $endTime->format('h:i A') }}</span>
                    <span class="meta-sub">{{ $durationLabel }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Booked On</span>
                    <span class="meta-value">{{ $appointment->created_at->format('d M Y') }}</span>
                </div>
            </div>

            @if(in_array($appointment->status, ['pending', 'confirmed']))
            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}"
                onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-cancel-danger">
                    <i class="bi bi-x-lg"></i> Cancel Appointment
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="detail-layout">

        {{-- ── Left Column ── --}}
        <div>

            {{-- Doctor Card --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <div class="detail-card-header-icon" style="background: var(--teal-light); color: var(--teal);">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <h6>Doctor</h6>
                </div>
                <div class="detail-card-body">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div class="doc-avatar-lg">
                            {{ strtoupper(substr($appointment->doctor->first_name, 0, 1)) }}{{ strtoupper(substr($appointment->doctor->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="doc-name-lg">
                                Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}
                            </div>
                            <div class="specialty-badge">{{ $appointment->doctor->specialty ?? 'General' }}</div>
                        </div>
                    </div>
                    <div class="info-row-grid">
                        <div class="info-row">
                            <div class="ir-label">Gender</div>
                            <div class="ir-value">{{ ucfirst($appointment->doctor->gender ?? '—') }}</div>
                        </div>
                        <div class="info-row">
                            <div class="ir-label">Contact</div>
                            <div class="ir-value">{{ $appointment->doctor->user->contact->contact_number ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Appointment Info Card --}}
            <div class="detail-card">
                <div class="detail-card-header">
                    <div class="detail-card-header-icon" style="background: #e7f1ff; color: #0d6efd;">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                    </div>
                    <h6>Appointment Info</h6>
                </div>
                <div class="detail-card-body">

                    {{-- Service --}}
                    @if($appointment->service)
                    <div class="detail-block" style="border-left-color: var(--teal);">
                        <div class="db-label">Service Type</div>
                        <div class="db-value" style="font-weight:600;">{{ $appointment->service->name }}</div>
                        @if($appointment->service->description)
                        <div class="db-value" style="margin-top:4px; color: var(--slate); font-size:0.8rem;">
                            {{ $appointment->service->description }}
                        </div>
                        @endif
                        @if($appointment->service->price)
                        <div class="price-tag">
                            <i class="bi bi-tag-fill"></i> ₱{{ number_format($appointment->service->price, 2) }}
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="detail-block" style="border-left-color: var(--border);">
                        <div class="db-label">Service Type</div>
                        <div class="db-empty">No specific service selected.</div>
                    </div>
                    @endif

                    {{-- Notes --}}
                    <div class="detail-block" style="border-left-color: var(--accent);">
                        <div class="db-label">Your Notes</div>
                        @if($appointment->notes)
                        <div class="db-value">{{ $appointment->notes }}</div>
                        @else
                        <div class="db-empty">No notes added for this appointment.</div>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Medical Record --}}
            @if($appointment->status === 'completed' && $appointment->medicalRecord)
            <div class="record-card">
                <div class="record-header">
                    <i class="bi bi-file-medical-fill" style="color:#fff; font-size:1.1rem;"></i>
                    <div>
                        <h6>Medical Record</h6>
                        <span>Consultation record from Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</span>
                    </div>
                </div>
                <div class="record-body">
                    <div class="record-grid">
                        <div class="detail-block" style="border-left-color: #0d6efd; margin-bottom:0;">
                            <div class="db-label">Diagnosis</div>
                            <div class="db-value">{{ $appointment->medicalRecord->diagnosis }}</div>
                        </div>
                        <div class="detail-block" style="border-left-color: var(--success); margin-bottom:0;">
                            <div class="db-label">Treatment</div>
                            <div class="db-value">{{ $appointment->medicalRecord->treatment }}</div>
                        </div>
                    </div>
                    @if($appointment->medicalRecord->notes)
                    <div class="detail-block" style="border-left-color: var(--accent); margin-top:12px; margin-bottom:0;">
                        <div class="db-label">Notes</div>
                        <div class="db-value">{{ $appointment->medicalRecord->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @elseif($appointment->status === 'completed' && !$appointment->medicalRecord)
            <div class="no-record-box">
                <i class="bi bi-file-medical fs-5"></i>
                No medical record has been added for this appointment yet.
            </div>
            @endif

        </div>

        {{-- ── Right Sidebar ── --}}
        <div class="sidebar-card">
            <div class="sidebar-header">
                <h6>Appointment Timeline</h6>
                <span>Progress of your booking</span>
            </div>
            <div class="sidebar-body">

                @php
                    $steps = [
                        'booked'    => ['label' => 'Booked',     'sub' => 'Appointment created',         'done' => true],
                        'pending'   => ['label' => 'Pending',    'sub' => 'Awaiting doctor confirmation', 'done' => true],
                        'confirmed' => ['label' => 'Confirmed',  'sub' => 'Doctor confirmed your slot',   'done' => in_array($appointment->status, ['confirmed','completed'])],
                        'completed' => ['label' => 'Completed',  'sub' => 'Visit done',                   'done' => $appointment->status === 'completed'],
                    ];

                    if ($appointment->status === 'cancelled') {
                        $steps = [
                            'booked'    => ['label' => 'Booked',     'sub' => 'Appointment created',      'done' => true],
                            'cancelled' => ['label' => 'Cancelled',  'sub' => 'Appointment was cancelled','done' => true, 'danger' => true],
                        ];
                    } elseif ($appointment->status === 'rescheduled') {
                        $steps['rescheduled'] = ['label' => 'Rescheduled', 'sub' => 'New time assigned', 'done' => true, 'purple' => true];
                    }

                    $currentStatus = $appointment->status;
                    $statusOrder = ['pending','confirmed','completed'];
                    $currentIdx  = array_search($currentStatus, $statusOrder);
                @endphp

                @foreach($steps as $key => $step)
                @php
                    $dotClass = 'pending';
                    if (!empty($step['danger'])) $dotClass = 'done';
                    elseif (!empty($step['purple'])) $dotClass = 'done';
                    elseif ($step['done']) $dotClass = 'done';
                    if ($key === $currentStatus && !in_array($currentStatus, ['completed','cancelled'])) $dotClass = 'current';
                @endphp
                <div class="timeline-item">
                    <div class="timeline-dot {{ $dotClass }}"
                        @if(!empty($step['danger'])) style="background: var(--danger);"
                        @elseif(!empty($step['purple'])) style="background: var(--purple);"
                        @endif
                    ></div>
                    <div>
                        <div class="timeline-label"
                            @if(!empty($step['danger'])) style="color: var(--danger);"
                            @elseif(!empty($step['purple'])) style="color: var(--purple);"
                            @elseif($step['done']) style="color: var(--navy);"
                            @else style="color: #bbb;"
                            @endif
                        >{{ $step['label'] }}</div>
                        <div class="timeline-sub">{{ $step['sub'] }}</div>
                    </div>
                    @if($step['done'])
                    <div style="margin-left:auto; color: var(--success); font-size:0.85rem;">
                        @if(!empty($step['danger']))
                        <i class="bi bi-x-circle-fill" style="color: var(--danger);"></i>
                        @elseif(!empty($step['purple']))
                        <i class="bi bi-arrow-repeat" style="color: var(--purple);"></i>
                        @else
                        <i class="bi bi-check-circle-fill"></i>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach

                {{-- Appointment ID --}}
                <div style="padding: 14px 20px; background: var(--mist);">
                    <div style="font-size:0.68rem; font-weight:700; color:#aaa; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:4px;">Appointment ID</div>
                    <div style="font-family:'DM Serif Display',serif; font-size:1rem; color: var(--navy);">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>

            </div>
        </div>

    </div>

</x-app-layout>