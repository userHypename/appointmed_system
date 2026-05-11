<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h2 fw-bold mb-1 bg-gradient-primary bg-clip-text" style="background: linear-gradient(135deg, #0d6efd, #0097a7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Admin Dashboard
                </h1>
                <p class="text-muted mb-0">
                    <i class="bi bi-person-circle me-1"></i> 
                    Welcome back, <span class="fw-semibold">{{ Auth::user()->admin->first_name ?? 'Admin' }}</span> — here's what's happening today
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white px-3 py-2 rounded-3 shadow-sm">
                    <i class="bi bi-calendar3 text-primary me-1"></i>
                    <span class="small text-muted">{{ now()->format('l, d F Y') }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-xl-3">
            <div class="stats-card stats-card-primary h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <span class="badge bg-primary-soft rounded-pill px-3 py-1">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6">{{ $totalUsers ?? 0 }}</h3>
                <p class="text-muted mb-0">Registered Users</p>
                <div class="stats-trend mt-2">
                    <i class="bi bi-arrow-up-short text-success"></i>
                    <small class="text-success">+12% from last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stats-card stats-card-success h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon">
                        <i class="bi bi-person-heart-fill fs-2"></i>
                    </div>
                    <span class="badge bg-success-soft rounded-pill px-3 py-1">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6">{{ $totalPatients ?? 0 }}</h3>
                <p class="text-muted mb-0">Active Patients</p>
                <div class="stats-trend mt-2">
                    <i class="bi bi-arrow-up-short text-success"></i>
                    <small class="text-success">+8% from last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stats-card stats-card-info h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon">
                        <i class="bi bi-person-badge-fill fs-2"></i>
                    </div>
                    <span class="badge bg-info-soft rounded-pill px-3 py-1">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6">{{ $totalDoctors ?? 0 }}</h3>
                <p class="text-muted mb-0">Available Doctors</p>
                <div class="stats-trend mt-2">
                    <i class="bi bi-arrow-up-short text-success"></i>
                    <small class="text-success">+5% from last month</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stats-card stats-card-warning h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon">
                        <i class="bi bi-calendar-check-fill fs-2"></i>
                    </div>
                    <span class="badge bg-warning-soft rounded-pill px-3 py-1">Total</span>
                </div>
                <h3 class="fw-bold mb-1 display-6">{{ $totalAppointments ?? 0 }}</h3>
                <p class="text-muted mb-0">Appointments</p>
                <div class="stats-trend mt-2">
                    <i class="bi bi-arrow-up-short text-success"></i>
                    <small class="text-success">+18% from last month</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Appointment Analytics</h6>
                            <small class="text-muted">Monthly appointment trends</small>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary rounded-pill me-1 px-3 chart-period" data-period="week">Week</button>
                            <button type="button" class="btn btn-primary rounded-pill px-3 chart-period active" data-period="month">Month</button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3 chart-period" data-period="year">Year</button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <canvas id="appointmentChart" height="280" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i>Role Distribution</h6>
                    <small class="text-muted">User breakdown by role</small>
                </div>
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center">
                    <canvas id="roleChart" width="200" height="200" style="max-width: 180px; max-height: 180px;"></canvas>
                    <div class="mt-4 w-100">
                        <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-3 bg-light">
                            <span><i class="bi bi-circle-fill text-primary me-2"></i> Admins</span>
                            <span class="fw-bold">{{ $totalAdmins ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalAdmins ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-3 bg-light">
                            <span><i class="bi bi-circle-fill text-info me-2"></i> Doctors</span>
                            <span class="fw-bold">{{ $totalDoctors ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalDoctors ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
                            <span><i class="bi bi-circle-fill text-success me-2"></i> Patients</span>
                            <span class="fw-bold">{{ $totalPatients ?? 0 }}</span>
                            <span class="text-muted small">{{ $totalUsers > 0 ? round((($totalPatients ?? 0) / $totalUsers) * 100, 1) : 0 }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Doctors + Recent Patients --}}
    <div class="row g-4 mb-5">
        {{-- Recent Doctors --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-icon bg-info-soft text-info rounded-3">
                            <i class="bi bi-person-badge-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Recent Doctors</h6>
                            <small class="text-muted">Latest registered doctors</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.index', ['role' => 'doctor']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentDoctors ?? [] as $user)
                        <div class="list-group-item border-0 border-bottom px-4 py-3 hover-bg-light">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle bg-gradient-info text-white">
                                    {{ strtoupper(substr($user->doctor?->first_name ?? $user->email, 0, 1)) }}{{ strtoupper(substr($user->doctor?->last_name ?? '', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">Dr. {{ $user->doctor?->first_name }} {{ $user->doctor?->last_name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light rounded-pill mb-1">{{ $user->doctor?->specialty ?? 'General' }}</span>
                                    <div>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-calendar3 me-1 small"></i>{{ $user->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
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
        </div>

        {{-- Recent Patients --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-icon bg-success-soft text-success rounded-3">
                            <i class="bi bi-person-heart-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Recent Patients</h6>
                            <small class="text-muted">Latest registered patients</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.index', ['role' => 'patient']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentPatients ?? [] as $user)
                        <div class="list-group-item border-0 border-bottom px-4 py-3 hover-bg-light">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle bg-gradient-success text-white">
                                    {{ strtoupper(substr($user->patient?->first_name ?? $user->email, 0, 1)) }}{{ strtoupper(substr($user->patient?->last_name ?? '', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $user->patient?->first_name }} {{ $user->patient?->last_name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                                <div class="text-end">
                                    @if($user->patient?->blood_type)
                                    <span class="badge bg-danger-soft text-danger rounded-pill mb-1">
                                        <i class="bi bi-droplet-fill me-1"></i>{{ $user->patient->blood_type }}
                                    </span>
                                    @endif
                                    <div>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-calendar3 me-1 small"></i>{{ $user->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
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
    </div>

    {{-- Quick Actions + Recent Activity --}}
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Actions</h6>
                    <small class="text-muted">Common administrative tasks</small>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('admin.users.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-primary-soft text-primary">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Manage Users</div>
                                <small class="text-muted">View, edit, delete users</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon bg-success-soft text-success">
                                <i class="bi bi-graph-up fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Reports & Analytics</div>
                                <small class="text-muted">View detailed reports</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <button class="quick-action-btn" data-bs-toggle="modal" data-bs-target="#announcementModal">
                            <div class="quick-action-icon bg-warning-soft text-warning">
                                <i class="bi bi-megaphone-fill fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Send Announcement</div>
                                <small class="text-muted">Broadcast to all users</small>
                            </div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-info"></i>Recent Activity</h6>
                        <small class="text-muted">Latest system events and updates</small>
                    </div>
                    <button class="btn btn-sm btn-link text-muted" onclick="location.reload()">
                        <i class="bi bi-arrow-repeat"></i> Refresh
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <div class="fw-semibold">New user registration</div>
                                    <small class="text-muted">5 minutes ago</small>
                                </div>
                                <p class="mb-0 small text-muted">John Doe joined as a Patient</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <div class="fw-semibold">Appointment scheduled</div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <p class="mb-0 small text-muted">Dr. Sarah Smith scheduled appointment with patient Michael Brown</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <div class="fw-semibold">Medical record updated</div>
                                    <small class="text-muted">3 hours ago</small>
                                </div>
                                <p class="mb-0 small text-muted">Patient record #1243 was modified by Dr. James Wilson</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <div class="fw-semibold">System report generated</div>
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

    {{-- Announcement Modal --}}
    <div class="modal fade" id="announcementModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-megaphone-fill text-primary me-2"></i>Send Announcement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <input type="text" class="form-control rounded-3" placeholder="Enter announcement subject">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea class="form-control rounded-3" rows="4" placeholder="Write your announcement here..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Send to</label>
                        <select class="form-select rounded-3">
                            <option>All Users</option>
                            <option>Patients Only</option>
                            <option>Doctors Only</option>
                            <option>Admins Only</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4">Send Announcement</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    /* Stats Cards */
    .stats-card {
        background: white;
        border-radius: 24px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
    }
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
    }
    .stats-card-primary::before { background: linear-gradient(135deg, #0d6efd, #0097a7); }
    .stats-card-success::before { background: linear-gradient(135deg, #198754, #2b8c5e); }
    .stats-card-info::before { background: linear-gradient(135deg, #0dcaf0, #17a2b8); }
    .stats-card-warning::before { background: linear-gradient(135deg, #ffc107, #fd7e14); }
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    }
    .stats-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stats-card-primary .stats-icon { background: rgba(13,110,253,0.1); color: #0d6efd; }
    .stats-card-success .stats-icon { background: rgba(25,135,84,0.1); color: #198754; }
    .stats-card-info .stats-icon { background: rgba(13,202,240,0.1); color: #0dcaf0; }
    .stats-card-warning .stats-icon { background: rgba(255,193,7,0.1); color: #ffc107; }
    .stats-trend { font-size: 0.7rem; }
    
    /* Avatar Styles */
    .avatar-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .bg-primary-soft { background: rgba(13,110,253,0.1); }
    .bg-success-soft { background: rgba(25,135,84,0.1); }
    .bg-info-soft { background: rgba(13,202,240,0.1); }
    .bg-warning-soft { background: rgba(255,193,7,0.1); }
    .bg-danger-soft { background: rgba(220,53,69,0.1); }
    .bg-gradient-primary { background: linear-gradient(135deg, #0d6efd, #0097a7); }
    .bg-gradient-info { background: linear-gradient(135deg, #0dcaf0, #17a2b8); }
    .bg-gradient-success { background: linear-gradient(135deg, #198754, #2b8c5e); }
    .bg-clip-text { background-clip: text; }
    
    /* Quick Action Buttons */
    .quick-action-btn {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 16px;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
        border: none;
        width: 100%;
        text-align: left;
    }
    .quick-action-btn:hover {
        background: #e9ecef;
        transform: translateX(4px);
    }
    .quick-action-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    /* Timeline */
    .timeline { padding: 1rem 1.5rem; }
    .timeline-item {
        display: flex;
        gap: 1rem;
        padding-bottom: 1.25rem;
        position: relative;
    }
    .timeline-item:not(:last-child) .timeline-marker::after {
        content: '';
        position: absolute;
        left: 4px;
        top: 20px;
        width: 2px;
        height: calc(100% - 8px);
        background: #e9ecef;
    }
    .timeline-marker {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-top: 6px;
        flex-shrink: 0;
        position: relative;
    }
    .timeline-content { flex-grow: 1; }
    .hover-bg-light:hover { background: #f8f9fa; }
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
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.05)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#0d6efd',
                        pointBorderColor: 'white',
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1a1a2e', titleColor: '#fff', bodyColor: '#ccc' } },
                    scales: { 
                        y: { beginAtZero: true, grid: { drawBorder: false, color: '#e9ecef' }, ticks: { stepSize: 30 } }, 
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
                    backgroundColor: ['#0d6efd', '#0dcaf0', '#198754'],
                    borderWidth: 0,
                    cutout: '65%',
                    hoverOffset: 10
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: true, 
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${ctx.raw} (${((ctx.raw / {{ $totalUsers ?? 1 }}) * 100).toFixed(1)}%)` } } } 
            }
        });
    }
    
    initChart('month');
    
    // Chart period switcher
    document.querySelectorAll('.chart-period').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.chart-period').forEach(b => b.classList.remove('btn-primary', 'active'));
            this.classList.add('btn-primary', 'active');
            this.classList.remove('btn-outline-secondary');
            document.querySelectorAll('.chart-period:not(.active)').forEach(b => {
                b.classList.add('btn-outline-secondary');
                b.classList.remove('btn-primary');
            });
            initChart(this.dataset.period);
        });
    });
</script>