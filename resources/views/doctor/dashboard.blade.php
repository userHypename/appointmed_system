<x-app-layout>

    <x-slot name="header">
        <div class="dashboard-header">
            <div>
                <div class="greeting-badge">Welcome Back, Doctor</div>
                <h1 class="doctor-name">
                    Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}
                </h1>
                <p class="header-subtitle">Here's your clinical practice overview for today</p>
            </div>
            <div class="header-date">
                <i class="bi bi-calendar3"></i>
                <span>{{ now()->format('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $totalToday }}</h3>
                <p class="stat-label">Today's Appointments</p>
            </div>
            <div class="stat-trend stat-trend-up">
                <i class="bi bi-arrow-up-short"></i> Today
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-info">
                <i class="bi bi-calendar-week"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $totalAppointments }}</h3>
                <p class="stat-label">Total Appointments</p>
            </div>
            <div class="stat-trend stat-trend-neutral">
                <i class="bi bi-dot"></i> Lifetime
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $totalCompleted }}</h3>
                <p class="stat-label">Completed</p>
            </div>
            <div class="stat-trend stat-trend-up">
                <i class="bi bi-check-lg"></i> Done
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $totalPatients }}</h3>
                <p class="stat-label">Unique Patients</p>
            </div>
            <div class="stat-trend stat-trend-neutral">
                <i class="bi bi-person"></i> Total
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="dashboard-grid">

        {{-- Today's Appointments --}}
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-header-left">
                    <div class="card-icon card-icon-blue">
                        <i class="bi bi-clipboard-pulse"></i>
                    </div>
                    <div>
                        <h3 class="card-title">Today's Schedule</h3>
                        <p class="card-subtitle">Patient appointments for today</p>
                    </div>
                </div>
                <div class="card-badge">{{ $todaysAppointments->count() }} patients</div>
            </div>

            <div class="card-body">
                @if($todaysAppointments->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <h4>No Appointments Today</h4>
                    <p>Your schedule is clear for today</p>
                </div>
                @else
                <div class="appointment-list">
                    @foreach($todaysAppointments as $appt)
                    <div class="appointment-item">
                        <div class="appointment-time">
                            {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                        </div>
                        <div class="appointment-divider"></div>
                        <div class="appointment-info">
                            <div class="patient-avatar">
                                {{ strtoupper(substr($appt->patient->first_name, 0, 1)) }}{{ strtoupper(substr($appt->patient->last_name, 0, 1)) }}
                            </div>
                            <div class="patient-details">
                                <div class="patient-name">
                                    {{ $appt->patient->first_name }} {{ $appt->patient->last_name }}
                                </div>
                                <div class="patient-type">
                                    <i class="bi bi-person-badge"></i> Patient
                                </div>
                            </div>
                        </div>
                        @php
                        $statusClasses = [
                            'pending' => 'status-pending',
                            'confirmed' => 'status-confirmed',
                            'completed' => 'status-completed',
                            'cancelled' => 'status-cancelled',
                            'rescheduled' => 'status-rescheduled',
                        ];
                        @endphp
                        <span class="status-badge {{ $statusClasses[$appt->status] ?? 'status-default' }}">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Availability --}}
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-header-left">
                    <div class="card-icon card-icon-purple">
                        <i class="bi bi-calendar-range"></i>
                    </div>
                    <div>
                        <h3 class="card-title">Availability</h3>
                        <p class="card-subtitle">Next 7 days schedule</p>
                    </div>
                </div>
                <i class="bi bi-clock-history card-icon-deco"></i>
            </div>

            <div class="card-body">
                @if($availabilities->isEmpty())
                <div class="empty-state compact">
                    <i class="bi bi-calendar-plus"></i>
                    <h4>No availability set</h4>
                    <p>Set your working hours</p>
                    <a href="{{ route('doctor.availabilities.index') }}" class="btn-outline">
                        Set Availability <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                @else
                <div class="availability-list">
                    @foreach($availabilities as $slot)
                    <div class="availability-item">
                        <div class="availability-date">
                            <span class="date-day">{{ $slot->available_date->format('D') }}</span>
                            <span class="date-num">{{ $slot->available_date->format('d') }}</span>
                            <span class="date-month">{{ $slot->available_date->format('M') }}</span>
                        </div>
                        <div class="availability-info">
                            <div class="time-range">
                                <i class="bi bi-clock"></i>
                                {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - 
                                {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                            </div>
                            <div class="availability-status">
                                <i class="bi bi-check-circle-fill"></i> Available
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="card-footer">
                    <a href="{{ route('doctor.availabilities.index') }}" class="btn-link">
                        Manage Schedule <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- Recent Medical Records --}}
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-header-left">
                    <div class="card-icon card-icon-green">
                        <i class="bi bi-file-earmark-medical"></i>
                    </div>
                    <div>
                        <h3 class="card-title">Recent Records</h3>
                        <p class="card-subtitle">Latest patient consultations</p>
                    </div>
                </div>
                <i class="bi bi-activity card-icon-deco"></i>
            </div>

            <div class="card-body">
                @if($recentMedicalRecords->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-folder2-open"></i>
                    <h4>No medical records</h4>
                    <p>Recent records will appear here</p>
                </div>
                @else
                <div class="records-list">
                    @foreach($recentMedicalRecords as $record)
                    <div class="record-item">
                        <div class="record-date">
                            <i class="bi bi-calendar3"></i>
                            {{ $record->created_at->format('M d, Y') }}
                        </div>
                        <div class="record-patient">
                            <div class="record-avatar">
                                {{ strtoupper(substr($record->appointment->patient->first_name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="record-name">
                                {{ $record->appointment->patient->first_name ?? '' }}
                                {{ $record->appointment->patient->last_name ?? '' }}
                            </div>
                        </div>
                        <div class="record-diagnosis">
                            <i class="bi bi-clipboard2"></i>
                            {{ Str::limit($record->diagnosis, 60) }}
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Notifications --}}
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-header-left">
                    <div class="card-icon card-icon-orange">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div>
                        <h3 class="card-title">Notifications</h3>
                        <p class="card-subtitle">Recent alerts & updates</p>
                    </div>
                </div>
                <div class="notification-count">{{ $notifications->count() }}</div>
            </div>

            <div class="card-body">
                @if($notifications->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <h4>No notifications</h4>
                    <p>You're all caught up!</p>
                </div>
                @else
                <div class="notifications-list">
                    @foreach($notifications->take(6) as $notif)
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-message">{{ $notif->message }}</p>
                            <span class="notification-time">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        /* ========================================
           PROFESSIONAL DOCTOR DASHBOARD STYLES
           ======================================== */
        
        :root {
            --primary: #0f5c8e;
            --primary-dark: #0a4166;
            --primary-light: #e8f2f9;
            --success: #2e7d5e;
            --success-light: #e8f5ee;
            --warning: #e6a017;
            --warning-light: #fef6e6;
            --info: #3b82f6;
            --info-light: #e8f4fd;
            --danger: #dc2626;
            --danger-light: #fef0ef;
            --purple: #7c3aed;
            --purple-light: #f3e8ff;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --gray-bg: #f8fafc;
            --dark: #1e293b;
            --white: #ffffff;
            --shadow: 0 1px 3px rgba(0,0,0,0.05), 0 10px 20px -5px rgba(0,0,0,0.05);
            --shadow-hover: 0 8px 25px -8px rgba(0,0,0,0.1);
            --radius: 20px;
            --radius-sm: 12px;
        }

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 8px;
        }

        .greeting-badge {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 30px;
            letter-spacing: 0.3px;
            margin-bottom: 12px;
        }

        .doctor-name {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0 0 6px 0;
        }

        .header-subtitle {
            color: var(--gray);
            font-size: 0.85rem;
            margin: 0;
        }

        .header-date {
            background: var(--white);
            padding: 8px 20px;
            border-radius: 40px;
            box-shadow: var(--shadow);
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--primary);
        }

        .header-date i {
            margin-right: 8px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 28px 0 32px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            transition: all 0.25s ease;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-light);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
            border-color: transparent;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon-primary { background: var(--primary-light); color: var(--primary); }
        .stat-icon-info { background: var(--info-light); color: var(--info); }
        .stat-icon-success { background: var(--success-light); color: var(--success); }
        .stat-icon-warning { background: var(--warning-light); color: var(--warning); }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin: 0;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--gray);
            margin: 4px 0 0;
        }

        .stat-trend {
            position: absolute;
            top: 16px;
            right: 16px;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 30px;
            font-weight: 500;
        }

        .stat-trend-up { background: var(--success-light); color: var(--success); }
        .stat-trend-neutral { background: var(--gray-bg); color: var(--gray); }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        /* Cards */
        .dashboard-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: all 0.25s ease;
            border: 1px solid var(--gray-light);
        }

        .dashboard-card:hover {
            box-shadow: var(--shadow-hover);
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .card-icon-blue { background: var(--primary-light); color: var(--primary); }
        .card-icon-purple { background: var(--purple-light); color: var(--purple); }
        .card-icon-green { background: var(--success-light); color: var(--success); }
        .card-icon-orange { background: var(--warning-light); color: var(--warning); }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0 0 4px 0;
        }

        .card-subtitle {
            font-size: 0.7rem;
            color: var(--gray);
            margin: 0;
        }

        .card-badge {
            background: var(--primary-light);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .card-icon-deco {
            font-size: 1.3rem;
            color: var(--gray-light);
        }

        .notification-count {
            background: var(--primary);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .card-body {
            padding: 20px 24px;
        }

        /* Appointment List */
        .appointment-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .appointment-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 8px 0;
        }

        .appointment-time {
            min-width: 75px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary);
        }

        .appointment-divider {
            width: 2px;
            height: 40px;
            background: var(--gray-light);
            border-radius: 2px;
        }

        .appointment-info {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .patient-avatar {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--success), #1e6b48);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .patient-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .patient-type {
            font-size: 0.7rem;
            color: var(--gray);
        }

        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .status-pending { background: var(--warning-light); color: var(--warning); }
        .status-confirmed { background: var(--info-light); color: var(--info); }
        .status-completed { background: var(--success-light); color: var(--success); }
        .status-cancelled { background: var(--danger-light); color: var(--danger); }
        .status-rescheduled { background: var(--purple-light); color: var(--purple); }

        /* Availability */
        .availability-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .availability-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px;
            background: var(--gray-bg);
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        .availability-item:hover {
            background: var(--primary-light);
        }

        .availability-date {
            text-align: center;
            min-width: 60px;
        }

        .date-day {
            font-size: 0.65rem;
            color: var(--gray);
            text-transform: uppercase;
            display: block;
        }

        .date-num {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
            display: block;
        }

        .date-month {
            font-size: 0.6rem;
            color: var(--gray);
            display: block;
        }

        .availability-info {
            flex: 1;
        }

        .time-range {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .time-range i {
            margin-right: 6px;
            color: var(--primary);
        }

        .availability-status {
            font-size: 0.7rem;
            color: var(--success);
        }

        .availability-status i {
            font-size: 0.65rem;
            margin-right: 4px;
        }

        /* Records */
        .records-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .record-item {
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-light);
        }

        .record-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .record-date {
            font-size: 0.7rem;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .record-patient {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .record-avatar {
            width: 32px;
            height: 32px;
            background: var(--success);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.7rem;
        }

        .record-name {
            font-weight: 600;
            font-size: 0.85rem;
        }

        .record-diagnosis {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* Notifications */
        .notifications-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .notification-item {
            display: flex;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-light);
        }

        .notification-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .notification-icon {
            width: 34px;
            height: 34px;
            background: var(--warning-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--warning);
        }

        .notification-message {
            font-size: 0.8rem;
            color: var(--dark);
            margin: 0 0 4px 0;
        }

        .notification-time {
            font-size: 0.65rem;
            color: var(--gray);
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state.compact {
            padding: 28px 20px;
        }

        .empty-state i {
            font-size: 2.5rem;
            color: var(--gray-light);
            margin-bottom: 12px;
            display: block;
        }

        .empty-state h4 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 0.75rem;
            color: var(--gray);
            margin-bottom: 16px;
        }

        /* Buttons */
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        .btn-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 10px;
            background: transparent;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.2s;
            border-radius: var(--radius-sm);
        }

        .btn-link:hover {
            background: var(--gray-bg);
        }

        .card-footer {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--gray-light);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .appointment-item {
                flex-wrap: wrap;
            }
            .appointment-divider {
                display: none;
            }
        }
    </style>

</x-app-layout>