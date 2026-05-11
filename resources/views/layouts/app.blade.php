<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Appointmed - {{ config('app.name', 'Healthcare Appointment System') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ====== CSS TOKENS / DESIGN VARIABLES ====== */
        :root {
            --color-sidebar-bg: #000000;
            --color-sidebar-text: #ffffff;
            --color-sidebar-active: #DC2626;
            --color-sidebar-hover: #991B1B;
            --color-accent: #DC2626;
            --color-accent-hover: #B91C1C;
            --color-accent-muted: #FEE2E2;
            --layout-sidebar-width: 280px;
            --layout-content-max-width: 1200px;
            --layout-content-padding: 2rem;
        }

        /* ====== LAYOUT STRUCTURE ====== */
        body {
            background: linear-gradient(135deg, #f8f8f8 0%, #ffffff 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .d-flex {
            display: flex;
        }

        /* ====== SIDEBAR REDESIGN ====== */
        .sidebar {
            background: var(--color-sidebar-bg);
            width: var(--layout-sidebar-width);
            z-index: 1040;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
        }

        .sidebar > div:first-child {
            flex: 1;
            padding: 1.5rem 1rem;
            overflow-y: auto;
        }

        /* Brand Logo */
        .brand-logo {
            color: var(--color-sidebar-text) !important;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .sidebar a .brand-logo {
            color: var(--color-sidebar-text) !important;
        }

        .sidebar small {
            color: rgba(255,255,255,0.7) !important;
        }

        /* User Info Section */
        .sidebar-user-info {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 1rem 0;
            margin: 1.5rem 0;
        }

        .sidebar-user-name {
            color: var(--color-sidebar-text) !important;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Navigation Links */
        .sidebar .nav {
            padding: 0;
            margin: 0;
        }

        .sidebar .nav-item {
            list-style: none;
            margin: 0.25rem 0;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            background: var(--color-sidebar-hover);
            color: var(--color-sidebar-text);
        }

        .sidebar .nav-link.active {
            background: var(--color-sidebar-active);
            color: var(--color-sidebar-text);
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 1.25rem;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* User Badge */
        .user-badge {
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
            background: var(--color-accent);
            color: var(--color-sidebar-text) !important;
            border-radius: 0.25rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Logout Section */
        .logout-section {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 1rem;
            margin-top: auto;
        }

        .logout-section .nav-link {
            color: #ff6b6b;
        }

        .logout-section .nav-link:hover {
            background: rgba(220, 38, 38, 0.2);
            color: #ff8787;
        }

        /* ====== MAIN CONTENT AREA REDESIGN ====== */
        .main-content {
            margin-left: var(--layout-sidebar-width);
            width: calc(100% - var(--layout-sidebar-width));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: transparent;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(255,255,255,0.95);
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 2rem;
        }

        /* Page Header / Heading Section */
        @isset($header)
            .page-header {
                padding: 2rem var(--layout-content-padding);
                border-bottom: 2px solid #e5e7eb;
                background: rgba(255,255,255,0.8);
            }
        @endisset

        /* Main Page Content */
        main {
            flex: 1;
            padding: var(--layout-content-padding);
            max-width: calc(var(--layout-content-max-width) + (var(--layout-content-padding) * 2));
            margin: 0 auto;
            width: 100%;
        }

        /* ====== RESPONSIVE DESIGN ====== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(calc(-1 * var(--layout-sidebar-width)));
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            main {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            --layout-sidebar-width: 100%;
            main {
                padding: 1rem;
            }
        }

        /* ====== PRIMARY COLOR OVERRIDES (Red Theme) ====== */
        .btn-primary,
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background: var(--color-accent) !important;
            border-color: var(--color-accent) !important;
            color: white !important;
        }

        .btn-primary:hover {
            background: var(--color-accent-hover) !important;
            border-color: var(--color-accent-hover) !important;
        }

        .btn-primary:focus,
        .btn-primary.focus {
            background: var(--color-accent-hover) !important;
            border-color: var(--color-accent-hover) !important;
            box-shadow: 0 0 0 0.25rem var(--color-accent-muted) !important;
        }

        /* Links */
        a, .text-primary {
            color: var(--color-accent) !important;
        }

        a:hover {
            color: var(--color-accent-hover) !important;
        }

        /* Form Focus States */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 0.25rem var(--color-accent-muted);
        }

        /* Badge Accents */
        .badge-primary {
            background: var(--color-accent) !important;
        }

        /* Alert colors */
        .alert-danger {
            background: var(--color-accent-muted);
            border-color: var(--color-accent);
            color: #7f1d1d;
        }

        /* Card styling */
        .card {
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        /* Smooth transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
    </style>
</head>

<body style="background-color: transparent;">

    <div class="d-flex">

        <!-- ==================== SIDEBAR ==================== -->
        <div class="sidebar text-dark vh-100 position-fixed overflow-auto d-flex flex-column"
            id="sidebar">
            <div class="p-3 flex-grow-1">

                <!-- Branding -->
                <a href="{{ route('dashboard') }}" class="d-block text-decoration-none mb-3">
                    <h4 class="brand-logo text-primary mb-0">
                        Appointmed
                    </h4>
                    <small class="text-muted d-block mt-1" style="font-size: 12px;">Medical Appointments</small>
                </a>

                {{-- User Info --}}
                <div class="mb-3 pb-2 sidebar-user-info">

                    <strong class="d-block sidebar-user-name">
                        @if(Auth::user()->role === 'admin' && Auth::user()->admin)
                        {{ Auth::user()->admin->first_name }} {{ Auth::user()->admin->last_name }}
                        @elseif(Auth::user()->role === 'doctor' && Auth::user()->doctor)
                        Dr. {{ Auth::user()->doctor->first_name }} {{ Auth::user()->doctor->last_name }}
                        @elseif(Auth::user()->role === 'patient' && Auth::user()->patient)
                        {{ Auth::user()->patient->first_name }} {{ Auth::user()->patient->last_name }}
                        @else
                        {{ Auth::user()->email }}
                        @endif
                    </strong>
                    <span class="badge user-badge mt-1">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>

                <!-- Navigation Menu (from navigation.blade.php) -->
                @include('layouts.navigation')

            </div>

            <!-- Logout -->
            <div class="logout-section">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="nav-link w-100 text-start border-0 bg-transparent d-flex align-items-center">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- ==================== MAIN CONTENT ==================== -->
        <div class="flex-grow-1 main-content">

            <!-- Top Navbar -->
            {{-- <nav class="card border-0 shadow-sm mx-3 mt-3" style="border-radius: 12px; background: white;">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center justify-content-end gap-3">
                        <!-- Mobile sidebar toggle -->
                        <button class="btn btn-link text-dark d-lg-none me-auto p-0" id="sidebarToggle"
                            style="font-size: 1.5rem;">
                            <i class="bi bi-list"></i>
                        </button>

                        <span class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ now()->format('l, d F Y') }}
                        </span>

                        <div class="vr text-muted"></div>

                        <div class="dropdown">
                            <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 p-0"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
                                    style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    @if(Auth::user()->role === 'admin' && Auth::user()->admin)
                                    {{ strtoupper(substr(Auth::user()->admin->first_name, 0, 1)) }}
                                    @elseif(Auth::user()->role === 'doctor' && Auth::user()->doctor)
                                    {{ strtoupper(substr(Auth::user()->doctor->first_name, 0, 1)) }}
                                    @elseif(Auth::user()->role === 'patient' && Auth::user()->patient)
                                    {{ strtoupper(substr(Auth::user()->patient->first_name, 0, 1)) }}
                                    @else
                                    {{ strtoupper(substr(Auth::user()->email, 0, 1)) }}
                                    @endif
                                </div>
                                <span class="text-dark fw-medium">
                                    @if(Auth::user()->role === 'admin' && Auth::user()->admin)
                                    {{ Auth::user()->admin->first_name }} {{ Auth::user()->admin->last_name }}
                                    @elseif(Auth::user()->role === 'doctor' && Auth::user()->doctor)
                                    Dr. {{ Auth::user()->doctor->first_name }} {{ Auth::user()->doctor->last_name }}
                                    @elseif(Auth::user()->role === 'patient' && Auth::user()->patient)
                                    {{ Auth::user()->patient->first_name }} {{ Auth::user()->patient->last_name }}
                                    @else
                                    {{ Auth::user()->email }}
                                    @endif
                                </span>
                                <i class="bi bi-chevron-down text-muted small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i> Profile Settings
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav> --}}

            <!-- Page Heading -->
            @isset($header)
            <div class="px-4 pt-4 pb-3 border-bottom">
                {{ $header }}
            </div>
            @endisset

            <!-- Page Content -->
            <main class="p-4">
                {{ $slot }}
            </main>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Modal auto-show (kept from your original)
        let myModalEl = document.querySelector('[data-modal="1"]');
        if (myModalEl) {
            const myModal = new bootstrap.Modal(myModalEl);
            myModal.show();
        }

        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
    </script>

</body>

</html>