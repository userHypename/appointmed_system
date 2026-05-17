<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="page-title">
                    <span class="text-gradient">Admin Dashboard</span>
                </h1>
                <p class="page-subtitle">
                    <i class="bi bi-person-circle me-1"></i> 
                    Welcome back, <span class="fw-semibold text-dark">{{ Auth::user()->admin->first_name ?? 'Admin' }}</span> — here's your practice overview
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="px-3 py-2 bg-white rounded-3 shadow-sm">
                    <i class="bi bi-calendar3 text-primary me-1"></i>
                    <span class="small text-muted">{{ now()->format('l, d F Y') }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(15, 92, 142, 0.1); color: var(--primary);">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <span class="badge-modern bg-light text-muted">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6" style="color: var(--primary);">{{ $totalUsers ?? 0 }}</h3>
                <p class="text-muted mb-0 small">Registered Users</p>
                <div class="mt-2">
                    <span class="badge bg-success-light text-success">
                        <i class="bi bi-arrow-up-short"></i> +12%
                    </span>
                    <small class="text-muted ms-1">vs last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(46, 125, 94, 0.1); color: var(--success);">
                        <i class="bi bi-person-heart-fill fs-3"></i>
                    </div>
                    <span class="badge-modern bg-light text-muted">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6" style="color: var(--success);">{{ $totalPatients ?? 0 }}</h3>
                <p class="text-muted mb-0 small">Active Patients</p>
                <div class="mt-2">
                    <span class="badge bg-success-light text-success">
                        <i class="bi bi-arrow-up-short"></i> +8%
                    </span>
                    <small class="text-muted ms-1">vs last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: var(--info);">
                        <i class="bi bi-person-badge-fill fs-3"></i>
                    </div>
                    <span class="badge-modern bg-light text-muted">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6" style="color: var(--info);">{{ $totalDoctors ?? 0 }}</h3>
                <p class="text-muted mb-0 small">Medical Staff</p>
                <div class="mt-2">
                    <span class="badge bg-success-light text-success">
                        <i class="bi bi-arrow-up-short"></i> +5%
                    </span>
                    <small class="text-muted ms-1">vs last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(230, 168, 23, 0.1); color: var(--warning);">
                        <i class="bi bi-calendar-check-fill fs-3"></i>
                    </div>
                    <span class="badge-modern bg-light text-muted">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6" style="color: var(--warning);">{{ $totalAppointments ?? 0 }}</h3>
                <p class="text-muted mb-0 small">Appointments</p>
                <div class="mt-2">
                    <span class="badge bg-success-light text-success">
                        <i class="bi bi-arrow-up-short"></i> +18%
                    </span>
                    <small class="text-muted ms-1">vs last month</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title">
                            <i class="bi bi-graph-up me-2 text-primary"></i>Appointment Analytics
                        </h5>
                        <small class="text-muted">Monthly appointment trends and statistics</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary rounded-pill me-1 px-3 chart-period" data-period="week">Week</button>
                        <button type="button" class="btn btn-primary rounded-pill px-3 chart-period active" data-period="month">Month</button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3 chart-period" data-period="year">Year</button>
                    </div>
                </div>
                <div class="p-4">
                    <canvas id="appointmentChart" height="280" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-modern h-100">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>User Distribution
                    </h5>
                    <small class="text-muted">Breakdown by role</small>
                </div>
                <div class="p-4 d-flex flex-column align-items-center">
                    <canvas id="roleChart" width="200" height="200" style="max-width: 180px; max-height: 180px;"></canvas>
                    <div class="mt-4 w-100">
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-3" style="background: var(--bg-light);">
                            <span><i class="bi bi-circle-fill me-2" style="color: var(--primary);"></i> Admins</span>
                            <span class="fw-bold">{{ $totalAdmins ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalAdmins ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded-3" style="background: var(--bg-light);">
                            <span><i class="bi bi-circle-fill me-2" style="color: var(--info);"></i> Doctors</span>
                            <span class="fw-bold">{{ $totalDoctors ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalDoctors ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--bg-light);">
                            <span><i class="bi bi-circle-fill me-2" style="color: var(--success);"></i> Patients</span>
                            <span class="fw-bold">{{ $totalPatients ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalPatients ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity Section --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card-modern h-100">
                <div class="card-header-modern d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title">
                            <i class="bi bi-person-badge me-2 text-info"></i>Recent Doctors
                        </h5>
                        <small class="text-muted">Latest medical staff joined</small>
                    </div>
                    <a href="{{ route('admin.users.index', ['role' => 'doctor']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="p-0">
                    @forelse($recentDoctors ?? [] as $user)
                    <div class="d-flex align-items-center gap-3 p-4 border-bottom hover-bg-light">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                            style="width: 48px; height: 48px; font-size: 0.9rem; background: var(--info);">
                            {{ strtoupper(substr($user->doctor?->first_name ?? $user->email, 0, 1)) }}{{ strtoupper(substr($user->doctor?->last_name ?? '', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Dr. {{ $user->doctor?->first_name }} {{ $user->doctor?->last_name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                            <div><span class="badge-modern bg-info-light text-info mt-1">{{ $user->doctor?->specialty ?? 'General Practice' }}</span></div>
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block">
                                <i class="bi bi-calendar3 me-1"></i>{{ $user->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-person-badge fs-1 d-block mb-2 opacity-25"></i>
                        <p>No doctors registered yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-modern h-100">
                <div class="card-header-modern d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title">
                            <i class="bi bi-person-heart me-2 text-success"></i>Recent Patients
                        </h5>
                        <small class="text-muted">Latest patients registered</small>
                    </div>
                    <a href="{{ route('admin.users.index', ['role' => 'patient']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="p-0">
                    @forelse($recentPatients ?? [] as $user)
                    <div class="d-flex align-items-center gap-3 p-4 border-bottom hover-bg-light">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                            style="width: 48px; height: 48px; font-size: 0.9rem; background: var(--success);">
                            {{ strtoupper(substr($user->patient?->first_name ?? $user->email, 0, 1)) }}{{ strtoupper(substr($user->patient?->last_name ?? '', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $user->patient?->first_name }} {{ $user->patient?->last_name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                            @if($user->patient?->blood_type)
                            <div><span class="badge-modern bg-danger-light text-danger mt-1">{{ $user->patient->blood_type }}</span></div>
                            @endif
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block">
                                <i class="bi bi-calendar3 me-1"></i>{{ $user->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-person-heart fs-1 d-block mb-2 opacity-25"></i>
                        <p>No patients registered yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions & Recent Activity --}}
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Actions
                    </h5>
                    <small class="text-muted">Common administrative tasks</small>
                </div>
                <div class="p-4">
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('admin.users.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon" style="background: rgba(15, 92, 142, 0.1); color: var(--primary);">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Manage Users</div>
                                <small class="text-muted">View, edit, and manage user accounts</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon" style="background: rgba(46, 125, 94, 0.1); color: var(--success);">
                                <i class="bi bi-graph-up fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">View Reports</div>
                                <small class="text-muted">Analytics and performance metrics</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('admin.patient-records.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon" style="background: rgba(52, 152, 219, 0.1); color: var(--info);">
                                <i class="bi bi-clipboard2-pulse fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Patient Records</div>
                                <small class="text-muted">Access and update medical records</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">
                            <i class="bi bi-activity me-2 text-primary"></i>Recent Activity
                        </h5>
                        <small class="text-muted">Latest system events and updates</small>
                    </div>
                    <button class="btn btn-sm btn-link text-muted" onclick="location.reload()">
                        <i class="bi bi-arrow-repeat"></i> Refresh
                    </button>
                </div>
                <div class="p-4">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker" style="background: var(--primary);"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold">New user registration</span>
                                    <small class="text-muted">5 minutes ago</small>
                                </div>
                                <p class="mb-0 small text-muted">John Doe joined as a Patient</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker" style="background: var(--success);"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold">Appointment scheduled</span>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <p class="mb-0 small text-muted">Dr. Sarah Smith scheduled appointment with patient Michael Brown</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker" style="background: var(--info);"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold">Medical record updated</span>
                                    <small class="text-muted">3 hours ago</small>
                                </div>
                                <p class="mb-0 small text-muted">Patient record #1243 was modified by Dr. James Wilson</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker" style="background: var(--warning);"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold">System report generated</span>
                                    <small class="text-muted">Yesterday</small>
                                </div>
                                <p class="mb-0 small text-muted">Monthly analytics report was generated</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    /* Quick Action Buttons */
    .quick-action-btn {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-light);
        border-radius: var(--radius-md);
        text-decoration: none;
        color: inherit;
        transition: var(--transition-default);
        border: 1px solid transparent;
    }
    
    .quick-action-btn:hover {
        background: white;
        border-color: var(--gray-light);
        transform: translateX(4px);
        box-shadow: var(--shadow-sm);
    }
    
    .quick-action-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    /* Timeline */
    .timeline-item {
        display: flex;
        gap: 1rem;
        padding-bottom: 1.25rem;
        position: relative;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .timeline-item:not(:last-child) .timeline-marker::after {
        content: '';
        position: absolute;
        left: 1px;
        top: 16px;
        width: 2px;
        height: calc(100% - 8px);
        background: var(--gray-light);
    }
    
    .timeline-marker {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        margin-top: 8px;
        flex-shrink: 0;
        position: relative;
    }
    
    .timeline-content {
        flex-grow: 1;
    }
    
    /* Utility Classes */
    .hover-bg-light:hover {
        background: var(--bg-light);
        cursor: pointer;
    }
    
    .bg-success-light {
        background: rgba(46, 125, 94, 0.1);
        color: var(--success);
    }
    
    .bg-info-light {
        background: rgba(52, 152, 219, 0.1);
        color: var(--info);
    }
    
    .bg-danger-light {
        background: rgba(199, 62, 58, 0.1);
        color: var(--danger);
    }
    
    .border-bottom {
        border-bottom: 1px solid var(--gray-light) !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Appointment Chart
    let appointmentChart;
    const chartData = {
        week: { labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], data: [12, 19, 15, 17, 24, 18, 22] },
        month: { labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'], data: [65, 72, 88, 94] },
        year: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], data: [45, 52, 58, 62, 70, 85, 92, 98, 105, 112, 118, 125] }
    };
    
    function initChart(period = 'month') {
        const ctx = document.getElementById('appointmentChart')?.getContext('2d');
        if(ctx) {
            if(appointmentChart) appointmentChart.destroy();
            appointmentChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData[period].labels,
                    datasets: [{
                        label: 'Appointments',
                        data: chartData[period].data,
                        borderColor: '#0f5c8e',
                        backgroundColor: 'rgba(15, 92, 142, 0.05)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#0f5c8e',
                        pointBorderColor: 'white',
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#1e2a3e', titleColor: '#fff', bodyColor: '#e2e8f0' }
                    },
                    scales: { 
                        y: { beginAtZero: true, grid: { drawBorder: false, color: '#e2e8f0' }, ticks: { stepSize: 30 } }, 
                        x: { grid: { display: false } } 
                    }
                }
            });
        }
    }
    
    // Role Chart
    const roleCtx = document.getElementById('roleChart')?.getContext('2d');
    if(roleCtx) {
        new Chart(roleCtx, {
            type: 'doughnut',
            data: {
                labels: ['Admins', 'Doctors', 'Patients'],
                datasets: [{
                    data: [{{ $totalAdmins ?? 0 }}, {{ $totalDoctors ?? 0 }}, {{ $totalPatients ?? 0 }}],
                    backgroundColor: ['#0f5c8e', '#3498db', '#2e7d5e'],
                    borderWidth: 0,
                    cutout: '65%',
                    hoverOffset: 10
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: true, 
                plugins: { 
                    legend: { display: false }, 
                    tooltip: { 
                        callbacks: { 
                            label: (ctx) => `${ctx.label}: ${ctx.raw} (${((ctx.raw / {{ $totalUsers ?? 1 }}) * 100).toFixed(1)}%)` 
                        } 
                    } 
                } 
            }
        });
    }
    
    initChart('month');
    
    // Chart period switcher
    document.querySelectorAll('.chart-period').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.chart-period').forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.add('btn-primary', 'active');
            this.classList.remove('btn-outline-secondary');
            initChart(this.dataset.period);
        });
    });
</script>