<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="appt-page-title mb-0">My Appointments</h5>
                <small class="appt-page-sub">View and manage your appointments</small>
            </div>
            <a href="{{ route('patient.appointments.create') }}" class="btn-book-new">
                <i class="bi bi-plus-lg"></i> Book Appointment
            </a>
        </div>
    </x-slot>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal: #0a9396;
            --teal-light: #e0f4f4;
            --teal-mid: #94d2bd;
            --navy: #0d2136;
            --slate: #4a5568;
            --mist: #f0f4f8;
            --border: #dde3ec;
            --white: #ffffff;
            --accent: #ee9b00;
            --accent-light: #fff8e6;
            --danger: #e63946;
            --danger-light: #fdecea;
            --success: #2d6a4f;
            --success-light: #d8f3dc;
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

        .btn-book-new {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--teal);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s;
        }
        .btn-book-new:hover { background: #088b8e; color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(10,147,150,0.3); }

        /* ── Flash ── */
        .flash-success {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--success-light);
            border-left: 3px solid var(--success);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            color: var(--success);
            font-size: 0.84rem;
            margin-bottom: 20px;
        }
        .flash-close {
            margin-left: auto;
            background: none;
            border: none;
            color: var(--success);
            cursor: pointer;
            font-size: 1rem;
            line-height: 1;
            opacity: 0.6;
        }
        .flash-close:hover { opacity: 1; }

        /* ── Stat Cards ── */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        @media (max-width: 600px) { .stats-grid { grid-template-columns: 1fr; } }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-left: 4px solid transparent;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-card.upcoming { border-left-color: var(--teal); }
        .stat-card.completed { border-left-color: var(--success); }
        .stat-card.cancelled { border-left-color: var(--danger); }

        .stat-icon {
            width: 46px; height: 46px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-card.upcoming .stat-icon { background: var(--teal-light); color: var(--teal); }
        .stat-card.completed .stat-icon { background: var(--success-light); color: var(--success); }
        .stat-card.cancelled .stat-icon { background: var(--danger-light); color: var(--danger); }

        .stat-num {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--navy);
            line-height: 1;
        }
        .stat-label { font-size: 0.78rem; color: var(--slate); margin-top: 2px; }
        .stat-badge {
            margin-left: auto;
            font-size: 0.68rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
        }
        .stat-card.upcoming .stat-badge { background: var(--teal-light); color: var(--teal); }
        .stat-card.completed .stat-badge { background: var(--success-light); color: var(--success); }
        .stat-card.cancelled .stat-badge { background: var(--danger-light); color: var(--danger); }

        /* ── Filter Bar ── */
        .filter-card {
            background: var(--white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            padding: 14px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .filter-label { font-size: 0.72rem; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; white-space: nowrap; }
        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 5px 14px;
            border-radius: 50px;
            border: 1.5px solid var(--border);
            background: transparent;
            color: var(--slate);
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
        }
        .filter-btn:hover { border-color: var(--teal); color: var(--teal); }
        .filter-btn.active { background: var(--teal); border-color: var(--teal); color: #fff; }

        /* ── Table Card ── */
        .table-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--mist);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .table-card-header h6 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.05rem;
            color: var(--navy);
            margin: 0;
        }
        .table-count-badge {
            background: var(--mist);
            color: var(--slate);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
        }

        /* Table */
        .appt-table { width: 100%; border-collapse: collapse; }
        .appt-table thead tr { background: var(--mist); }
        .appt-table th {
            padding: 10px 20px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #aaa;
            text-align: left;
            border: none;
            white-space: nowrap;
        }
        .appt-table td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--mist);
            vertical-align: middle;
        }
        .appt-table tbody tr:last-child td { border-bottom: none; }
        .appt-table tbody tr { transition: background 0.12s; }
        .appt-table tbody tr:hover { background: #fafcff; }

        /* Doctor avatar */
        .doc-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--teal);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.72rem;
            flex-shrink: 0;
        }
        .doc-name { font-size: 0.85rem; font-weight: 500; color: var(--navy); }
        .doc-spec { font-size: 0.72rem; color: #aaa; }

        /* Date/time */
        .appt-date { font-size: 0.85rem; font-weight: 500; color: var(--navy); }
        .appt-time { font-size: 0.72rem; color: #aaa; }

        /* Service badge */
        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
            background: var(--success-light);
            color: var(--success);
        }

        /* Status badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .status-badge.pending   { background: var(--accent-light); color: #b47800; }
        .status-badge.confirmed { background: var(--teal-light); color: var(--teal); }
        .status-badge.completed { background: var(--success-light); color: var(--success); }
        .status-badge.cancelled { background: var(--danger-light); color: var(--danger); }
        .status-badge.rescheduled { background: var(--purple-light); color: var(--purple); }

        /* Action button */
        .action-btn {
            width: 32px; height: 32px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            background: var(--white);
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--slate);
            font-size: 0.9rem;
            transition: all 0.15s;
        }
        .action-btn:hover { border-color: var(--teal); color: var(--teal); background: var(--teal-light); }

        /* Dropdown */
        .dropdown-menu {
            border: 1.5px solid var(--border) !important;
            border-radius: var(--radius-sm) !important;
            box-shadow: var(--shadow-md) !important;
            padding: 6px !important;
        }
        .dropdown-item {
            border-radius: 6px !important;
            font-size: 0.82rem !important;
            padding: 8px 12px !important;
            color: var(--slate) !important;
            display: flex; align-items: center; gap: 8px;
        }
        .dropdown-item:hover { background: var(--mist) !important; color: var(--navy) !important; }
        .dropdown-item.text-danger { color: var(--danger) !important; }
        .dropdown-item.text-danger:hover { background: var(--danger-light) !important; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-icon {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: var(--mist);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: #ccc;
            margin: 0 auto 16px;
        }
        .empty-title { font-family: 'DM Serif Display', serif; font-size: 1.1rem; color: var(--navy); margin-bottom: 6px; }
        .empty-sub { font-size: 0.82rem; color: #aaa; }
        .empty-sub a { color: var(--teal); text-decoration: none; }
        .empty-sub a:hover { text-decoration: underline; }

        /* Pagination */
        .pagination-row {
            padding: 14px 22px;
            border-top: 1px solid var(--mist);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .pagination-info { font-size: 0.78rem; color: #aaa; }
    </style>

    {{-- Flash --}}
    @if(session('success'))
    <div class="flash-success" id="flashMsg">
        <i class="bi bi-check-circle-fill fs-5"></i>
        {{ session('success') }}
        <button class="flash-close" onclick="document.getElementById('flashMsg').remove()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    @endif

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card upcoming">
            <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
                <div class="stat-num">{{ $totalUpcoming }}</div>
                <div class="stat-label">Upcoming</div>
            </div>
            <span class="stat-badge">Soon</span>
        </div>
        <div class="stat-card completed">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-num">{{ $totalCompleted }}</div>
                <div class="stat-label">Completed</div>
            </div>
            <span class="stat-badge">Done</span>
        </div>
        <div class="stat-card cancelled">
            <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div>
                <div class="stat-num">{{ $totalCancelled }}</div>
                <div class="stat-label">Cancelled</div>
            </div>
            <span class="stat-badge">Void</span>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-card">
        <span class="filter-label">Filter</span>
        @foreach(['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'rescheduled' => 'Rescheduled'] as $value => $label)
        <a href="{{ route('patient.appointments.index', ['status' => $value]) }}"
            class="filter-btn {{ request('status', '') === $value ? 'active' : '' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="table-card">
        <div class="table-card-header">
            <h6>Appointments</h6>
            <span class="table-count-badge">{{ $appointments->total() }} total</span>
        </div>

        <div style="overflow-x: auto;">
            <table class="appt-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Doctor</th>
                        <th>Date & Time</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                    @php
                        $statusIcons = [
                            'pending'     => 'bi-clock-fill',
                            'confirmed'   => 'bi-check-circle',
                            'completed'   => 'bi-check-circle-fill',
                            'cancelled'   => 'bi-x-circle-fill',
                            'rescheduled' => 'bi-arrow-repeat',
                        ];
                    @endphp
                    <tr>
                        <td style="font-size:0.78rem; color:#aaa; width:44px;">
                            {{ ($appointments->currentPage() - 1) * $appointments->perPage() + $loop->iteration }}
                        </td>

                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="doc-avatar">
                                    {{ strtoupper(substr($appointment->doctor->first_name, 0, 1)) }}{{ strtoupper(substr($appointment->doctor->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="doc-name">Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</div>
                                    <div class="doc-spec">{{ $appointment->doctor->specialty ?? 'General' }}</div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="appt-date">{{ $appointment->appointment_date->format('d M Y') }}</div>
                            <div class="appt-time">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</div>
                        </td>

                        <td>
                            @if($appointment->service)
                            <span class="service-badge">
                                <i class="bi bi-clipboard2-pulse"></i>
                                {{ Str::limit($appointment->service->name, 20) }}
                            </span>
                            @else
                            <span style="color:#ccc; font-size:0.8rem;">—</span>
                            @endif
                        </td>

                        <td>
                            <span class="status-badge {{ $appointment->status }}">
                                <i class="bi {{ $statusIcons[$appointment->status] ?? 'bi-circle' }}"></i>
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>

                        <td style="text-align:center;">
                            <div class="dropdown">
                                <button class="action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('patient.appointments.show', $appointment) }}">
                                            <i class="bi bi-eye" style="color: var(--teal);"></i> View Details
                                        </a>
                                    </li>
                                    @if(in_array($appointment->status, ['pending', 'confirmed']))
                                    <li><hr style="margin: 4px 0; border-color: var(--mist);"></li>
                                    <li>
                                        <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}"
                                            onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dropdown-item text-danger" style="width:100%; background:none; border:none; text-align:left; cursor:pointer;">
                                                <i class="bi bi-x-lg"></i> Cancel
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="border:none;">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                                <div class="empty-title">No appointments found</div>
                                <div class="empty-sub">
                                    <a href="{{ route('patient.appointments.create') }}">Book your first appointment</a>
                                    or <a href="{{ route('patient.doctors.index') }}">find a doctor</a>.
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($appointments, 'hasPages') && $appointments->hasPages())
        <div class="pagination-row">
            <span class="pagination-info">
                Showing {{ $appointments->firstItem() }}–{{ $appointments->lastItem() }} of {{ $appointments->total() }} appointments
            </span>
            {{ $appointments->links() }}
        </div>
        @endif
    </div>

</x-app-layout>