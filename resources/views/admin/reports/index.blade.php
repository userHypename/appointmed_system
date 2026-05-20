<x-app-layout>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="reports-header-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Analytics & Reports</h5>
                    <small class="text-muted">View system statistics and performance metrics</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-printer"></i> Print Report
                </button>
                <button onclick="exportToExcel()" class="btn btn-outline-success btn-sm rounded-pill px-3">
                    <i class="bi bi-file-excel"></i> Export
                </button>
            </div>
        </div>
    </x-slot>

    <style>
        .reports-header-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: #EFF6FF;
            color: #2563EB;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 8px 25px -8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .stat-icon-primary { background: #EFF6FF; color: #2563EB; }
        .stat-icon-success { background: #E8F5EE; color: #2E7D5E; }
        .stat-icon-warning { background: #FEF6E6; color: #E6A017; }
        .stat-icon-danger { background: #FEF0EF; color: #DC2626; }
        .stat-icon-info { background: #E8F4FD; color: #0F5C8E; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: #1E293B; margin: 0; }
        .stat-label { font-size: 0.75rem; color: #64748B; margin: 5px 0 0; }
        .report-section {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .report-section-header {
            padding: 16px 20px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }
        .report-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1E293B;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .table-reports {
            width: 100%;
        }
        .table-reports thead th {
            background: #F8FAFC;
            padding: 12px 16px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748B;
            border-bottom: 1px solid #E2E8F0;
        }
        .table-reports tbody td {
            padding: 12px 16px;
            font-size: 0.85rem;
            color: #1E293B;
            border-bottom: 1px solid #E2E8F0;
        }
        .table-reports tbody tr:hover {
            background: #F8FAFC;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .status-completed { background: #E8F5EE; color: #2E7D5E; }
        .status-pending { background: #FEF6E6; color: #E6A017; }
        .status-confirmed { background: #EFF6FF; color: #2563EB; }
        .status-cancelled { background: #FEF0EF; color: #DC2626; }
        .status-rescheduled { background: #F3E8FF; color: #7C3AED; }
        @media print {
            .btn, .top-nav, .sidebar, .cuf-footer, .cuf-btn-back {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .stat-card {
                break-inside: avoid;
            }
        }
    </style>

    <div class="container-fluid px-0">
        
        {{-- Stats Overview --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="stat-icon stat-icon-primary">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <small class="text-muted">Total</small>
                    </div>
                    <h3 class="stat-value">{{ $totalAppointments ?? 0 }}</h3>
                    <p class="stat-label">Total Appointments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="stat-icon stat-icon-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <small class="text-muted">Completed</small>
                    </div>
                    <h3 class="stat-value">{{ $completedAppointments ?? 0 }}</h3>
                    <p class="stat-label">Completed Appointments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="stat-icon stat-icon-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <small class="text-muted">Pending</small>
                    </div>
                    <h3 class="stat-value">{{ $pendingAppointments ?? 0 }}</h3>
                    <p class="stat-label">Pending Appointments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="stat-icon stat-icon-info">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <small class="text-muted">Doctors</small>
                    </div>
                    <h3 class="stat-value">{{ $totalDoctors ?? 0 }}</h3>
                    <p class="stat-label">Active Doctors</p>
                </div>
            </div>
        </div>

        {{-- Appointment Summary Table --}}
        <div class="report-section">
            <div class="report-section-header">
                <h5 class="report-section-title">
                    <i class="bi bi-table"></i> Appointment Summary
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table-reports table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments ?? [] as $index => $appointment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" 
                                         style="width: 32px; height: 32px; font-size: 0.7rem; font-weight: 600;">
                                        {{ strtoupper(substr($appointment->patient_first_name ?? 'N', 0, 1)) }}
                                        {{ strtoupper(substr($appointment->patient_last_name ?? 'A', 0, 1)) }}
                                    </div>
                                    <span>
                                        {{ $appointment->patient_first_name ?? 'N/A' }} 
                                        {{ $appointment->patient_last_name ?? '' }}
                                    </span>
                                </div>
                            </td>
                            <td>Dr. {{ $appointment->doctor_first_name ?? '' }} {{ $appointment->doctor_last_name ?? '' }}</td>
                            <td>{{ isset($appointment->appointment_date) ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') : 'N/A' }}</td>
                            <td>{{ isset($appointment->appointment_time) ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') : 'N/A' }}</td>
                            <td>
                                @php
                                    $statusClass = match($appointment->status ?? 'pending') {
                                        'completed' => 'status-completed',
                                        'confirmed' => 'status-confirmed',
                                        'pending' => 'status-pending',
                                        'cancelled' => 'status-cancelled',
                                        'rescheduled' => 'status-rescheduled',
                                        default => 'status-pending'
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($appointment->status ?? 'Pending') }}
                                </span>
                            </td>
                            <td>{{ isset($appointment->created_at) ? \Carbon\Carbon::parse($appointment->created_at)->format('M d, Y') : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                No appointment data available
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Doctor Performance --}}
        <div class="report-section">
            <div class="report-section-header">
                <h5 class="report-section-title">
                    <i class="bi bi-hospital"></i> Doctor Performance
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table-reports table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Doctor Name</th>
                            <th>Specialty</th>
                            <th>Total Appointments</th>
                            <th>Completed</th>
                            <th>Cancelled</th>
                            <th>Completion Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctorPerformance ?? [] as $index => $doctor)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>Dr. {{ $doctor->first_name ?? '' }} {{ $doctor->last_name ?? '' }}</td>
                            <td>{{ $doctor->specialty ?? 'General' }}</td>
                            <td class="fw-semibold">{{ $doctor->total_appointments ?? 0 }}</td>
                            <td class="text-success">{{ $doctor->completed_appointments ?? 0 }}</td>
                            <td class="text-danger">{{ $doctor->cancelled_appointments ?? 0 }}</td>
                            <td>
                                @php
                                    $total = ($doctor->total_appointments ?? 0);
                                    $completed = ($doctor->completed_appointments ?? 0);
                                    $rate = $total > 0 ? round(($completed / $total) * 100) : 0;
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 80px;">
                                        <div class="progress-bar bg-success" style="width: {{ $rate }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $rate }}%</small>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                No doctor performance data available
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Patient Visit History --}}
        <div class="report-section">
            <div class="report-section-header">
                <h5 class="report-section-title">
                    <i class="bi bi-people"></i> Patient Visit History
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table-reports table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient Name</th>
                            <th>Total Visits</th>
                            <th>Last Visit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patientVisits ?? [] as $index => $patient)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $patient->first_name ?? '' }} {{ $patient->last_name ?? '' }}</td>
                            <td class="fw-semibold">{{ $patient->total_visits ?? 0 }}</td>
                            <td>{{ isset($patient->last_visit) ? \Carbon\Carbon::parse($patient->last_visit)->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <span class="status-badge status-completed">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 0.6rem;"></i>
                                    Active
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                No patient visit data available
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function exportToExcel() {
            // Simple CSV export
            let csv = [];
            let rows = document.querySelectorAll('.table-reports tr');
            
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll('td, th');
                for (let j = 0; j < cols.length; j++) {
                    let text = cols[j].innerText.replace(/,/g, '');
                    row.push(text);
                }
                csv.push(row.join(','));
            }
            
            let blob = new Blob([csv.join('\n')], { type: 'text/csv' });
            let a = document.createElement('a');
            let url = URL.createObjectURL(blob);
            a.href = url;
            a.download = 'reports_export.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    </script>

</x-app-layout>