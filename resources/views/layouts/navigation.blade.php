<ul class="nav flex-column">

    @if(Auth::user()->role === 'admin')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> <span style="font-size: 14px;">Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
            href="{{ route('admin.users.index') }}">
            <i class="bi bi-people"></i> <span style="font-size: 14px;">Manage Users</span>
        </a>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.patient-records.*') ? 'active' : '' }}"
            href="{{ route('admin.patient-records.index') }}">
            <i class="bi bi-clipboard2-pulse"></i> <span style="font-size: 14px;">Patient Records</span>
        </a>
    </li> --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
            href="{{ route('admin.reports.index') }}">
            <i class="bi bi-graph-up"></i> <span style="font-size: 14px;">Reports</span>
        </a>
    </li>

    @elseif(Auth::user()->role === 'patient')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
            href="{{ route('patient.dashboard') }}">
            <i class="bi bi-house-door"></i> <span style="font-size: 14px;">Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.appointments.*') ? 'active' : '' }}"
            href="{{ route('patient.appointments.index') }}">
            <i class="bi bi-calendar-check"></i> <span style="font-size: 14px;">Appointments</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.doctors.*') ? 'active' : '' }}"
            href="{{ route('patient.doctors.index') }}">
            <i class="bi bi-search"></i> <span style="font-size: 14px;">Find Doctor</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}"
            href="{{ route('notifications.index') }}">
            <i class="bi bi-bell"></i>
            <span style="font-size: 14px;">Notifications</span>
            @if(isset($unreadNotifications) && $unreadNotifications > 0)
            <span class="badge ms-auto" style="background: #dc3545; font-size: 11px; padding: 3px 6px;">
                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
            </span>
            @endif
        </a>
    </li>

    @elseif(Auth::user()->role === 'doctor')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"
            href="{{ route('doctor.dashboard') }}">
            <i class="bi bi-house-door"></i> <span style="font-size: 14px;">Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.availabilities.*') ? 'active' : '' }}"
            href="{{ route('doctor.availabilities.index') }}">
            <i class="bi bi-clock-history"></i> <span style="font-size: 14px;">My Availability</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : '' }}"
            href="{{ route('doctor.appointments.index') }}">
            <i class="bi bi-calendar-event"></i>
            <span style="font-size: 14px;">Appointments</span>
            @if(isset($pendingAppointmentsCount) && $pendingAppointmentsCount > 0)
            <span class="badge ms-auto"
                style="background: #dc3545; font-size: 11px; padding: 3px 6px;">
                {{ $pendingAppointmentsCount > 99 ? '99+' : $pendingAppointmentsCount }}
            </span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.medical-records.*') ? 'active' : '' }}"
            href="{{ route('doctor.medical-records.index') }}">
            <i class="bi bi-file-medical"></i> <span style="font-size: 14px;">Medical Records</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}"
            href="{{ route('notifications.index') }}">
            <i class="bi bi-bell"></i>
            <span style="font-size: 14px;">Notifications</span>
            @if(isset($unreadNotifications) && $unreadNotifications > 0)
            <span class="badge ms-auto" style="background: #dc3545; font-size: 11px; padding: 3px 6px;">
                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
            </span>
            @endif
        </a>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.patient-records.*') ? 'active' : '' }}"
            href="{{ route('doctor.patient-records.index') }}">
            <i class="bi bi-clipboard2-pulse"></i> <span style="font-size: 14px;">Patient Records</span>
        </a>
    </li> --}}

    @endif

</ul>