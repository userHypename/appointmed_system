<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AppointMed - {{ config('app.name', 'Healthcare Appointment System') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ====== DESIGN SYSTEM TOKENS ====== */
        :root {
            --primary: #0f5c8e;
            --primary-dark: #0a4166;
            --primary-light: #e8f2f9;
            --primary-soft: #d4e6f5;
            --secondary: #2c7da0;
            --success: #2e7d5e;
            --success-light: #e6f4ef;
            --warning: #e6a817;
            --warning-light: #fef6e6;
            --danger: #c73e3a;
            --danger-light: #fef0ef;
            --info: #3498db;
            --info-light: #e8f4fd;
            --dark: #1e2a3e;
            --gray-dark: #4a5568;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --bg-light: #f7fafc;
            --white: #ffffff;
            
            --sidebar-bg: linear-gradient(180deg, #0b3b5c 0%, #082b44 100%);
            --sidebar-hover: rgba(255,255,255,0.1);
            --sidebar-active: #1e6f9f;
            
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.06);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.08);
            --shadow-xl: 0 20px 32px rgba(0,0,0,0.1);
            
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            
            --layout-sidebar: 280px;
            --transition-default: all 0.2s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-light);
            color: var(--dark);
            line-height: 1.5;
        }

        /* ====== SIDEBAR ====== */
        .sidebar {
            background: var(--sidebar-bg);
            width: var(--layout-sidebar);
            position: fixed;
            height: 100vh;
            z-index: 1040;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: var(--shadow-lg);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 4px;
        }

        /* Brand */
        .brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 20px;
        }

        .brand-logo {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff 0%, #b8d4e8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo i {
            -webkit-text-fill-color: white;
            background: none;
            font-size: 1.5rem;
        }

        .brand-tagline {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.55);
            letter-spacing: 0.3px;
        }

        /* User Profile in Sidebar */
        .sidebar-user {
            padding: 0 20px 20px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-avatar {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: 2px solid rgba(255,255,255,0.2);
        }

        .sidebar-user-name {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .sidebar-user-role {
            font-size: 0.68rem;
            padding: 4px 10px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: inline-block;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 0 12px;
        }

        .sidebar-nav-item {
            margin-bottom: 2px;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: var(--radius-md);
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition-default);
            position: relative;
        }

        .sidebar-nav-link i {
            width: 22px;
            font-size: 1.1rem;
        }

        .sidebar-nav-link:hover {
            background: var(--sidebar-hover);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-nav-link.active {
            background: var(--sidebar-active);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .sidebar-nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: white;
            border-radius: 0 3px 3px 0;
        }

        /* Logout Section */
        .sidebar-logout {
            padding: 20px;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.7);
            padding: 11px 16px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition-default);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .logout-btn:hover {
            background: rgba(199, 62, 58, 0.85);
            color: white;
        }

        /* ====== MAIN CONTENT ====== */
        .main-content {
            margin-left: var(--layout-sidebar);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--bg-light);
        }

        /* Top Navigation */
        .top-nav {
            background: var(--white);
            padding: 14px 32px;
            border-bottom: 1px solid var(--gray-light);
            position: sticky;
            top: 0;
            z-index: 1030;
            backdrop-filter: blur(0px);
            box-shadow: var(--shadow-sm);
        }

        /* Page Header */
        .page-header {
            padding: 28px 32px;
            background: var(--white);
            border-bottom: 1px solid var(--gray-light);
            margin-bottom: 0;
        }

        /* Main Content Area */
        .content-wrapper {
            padding: 32px;
            flex: 1;
            animation: fadeInUp 0.4s ease-out;
        }

        /* ====== CARD STYLES ====== */
        .card-modern {
            background: var(--white);
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: var(--transition-default);
            overflow: hidden;
        }

        .card-modern:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .card-header-modern {
            background: transparent;
            border-bottom: 1px solid var(--gray-light);
            padding: 20px 24px;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        /* ====== BUTTONS ====== */
        .btn-primary-modern {
            background: var(--primary);
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition-default);
            color: white;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-modern {
            background: transparent;
            border: 1px solid var(--gray-light);
            padding: 10px 24px;
            border-radius: var(--radius-md);
            font-weight: 500;
            transition: var(--transition-default);
        }

        .btn-outline-modern:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        /* ====== TABLES ====== */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background: var(--bg-light);
            padding: 16px 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-dark);
            border-bottom: 1px solid var(--gray-light);
        }

        .table-modern tbody td {
            padding: 16px 20px;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }

        .table-modern tbody tr {
            transition: var(--transition-default);
        }

        .table-modern tbody tr:hover {
            background: var(--bg-light);
        }

        /* ====== FORMS ====== */
        .form-label-modern {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-dark);
            margin-bottom: 8px;
        }

        .form-control-modern,
        .form-select-modern {
            border: 1px solid var(--gray-light);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            font-size: 0.875rem;
            transition: var(--transition-default);
        }

        .form-control-modern:focus,
        .form-select-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
            outline: none;
        }

        /* ====== BADGES ====== */
        .badge-modern {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-pending { background: var(--warning-light); color: #b87c00; }
        .badge-confirmed { background: var(--info-light); color: #0369a1; }
        .badge-completed { background: var(--success-light); color: #1e5a45; }
        .badge-cancelled { background: var(--danger-light); color: #a83c38; }

        /* ====== STATS CARDS ====== */
        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 20px;
            transition: var(--transition-default);
            border: 1px solid var(--gray-light);
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* ====== UTILITIES ====== */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Scroll to top button (optional) */
        .scroll-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 44px;
            height: 44px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 1050;
            box-shadow: var(--shadow-md);
        }

        .scroll-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-wrapper {
                padding: 20px;
            }

            .top-nav {
                padding: 12px 20px;
            }

            .page-header {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: 16px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.4s ease-out;
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <!-- ====== SIDEBAR ====== -->
        <div class="sidebar" id="sidebar">
            
            <!-- Brand -->
            <div class="brand">
                <div class="brand-logo">
                    <i class="bi bi-heart-pulse-fill"></i> AppointMed
                </div>
                <div class="brand-tagline">Healthcare Management System</div>
            </div>

            <!-- User Info -->
            <div class="sidebar-user">
                <div class="sidebar-avatar">
                    @if(Auth::user()->role === 'admin' && Auth::user()->admin)
                        {{ strtoupper(substr(Auth::user()->admin->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->admin->last_name, 0, 1)) }}
                    @elseif(Auth::user()->role === 'doctor' && Auth::user()->doctor)
                        {{ strtoupper(substr(Auth::user()->doctor->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->doctor->last_name, 0, 1)) }}
                    @elseif(Auth::user()->role === 'patient' && Auth::user()->patient)
                        {{ strtoupper(substr(Auth::user()->patient->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->patient->last_name, 0, 1)) }}
                    @else
                        {{ strtoupper(substr(Auth::user()->email, 0, 2)) }}
                    @endif
                </div>
                <div class="sidebar-user-name">
                    @if(Auth::user()->role === 'admin' && Auth::user()->admin)
                        {{ Auth::user()->admin->first_name }} {{ Auth::user()->admin->last_name }}
                    @elseif(Auth::user()->role === 'doctor' && Auth::user()->doctor)
                        Dr. {{ Auth::user()->doctor->first_name }} {{ Auth::user()->doctor->last_name }}
                    @elseif(Auth::user()->role === 'patient' && Auth::user()->patient)
                        {{ Auth::user()->patient->first_name }} {{ Auth::user()->patient->last_name }}
                    @else
                        {{ Auth::user()->email }}
                    @endif
                </div>
                <div class="sidebar-user-role">{{ ucfirst(Auth::user()->role) }}</div>
            </div>

            <!-- Navigation -->
            <div class="sidebar-nav">
                @include('layouts.navigation')
            </div>

            <!-- Logout -->
            <div class="sidebar-logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- ====== MAIN CONTENT ====== -->
        <div class="main-content">

            <!-- Top Navigation Bar -->
            <nav class="top-nav">
                <div class="d-flex align-items-center justify-content-between">
                    <button class="btn btn-link text-dark d-lg-none p-0" id="mobileMenuToggle" style="font-size: 1.5rem;">
                        <i class="bi bi-list"></i>
                    </button>
                    <div></div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ now()->format('l, d F Y') }}
                        </span>
                        <div class="vr text-muted"></div>
                        <div class="dropdown">
                            <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" 
                                type="button" data-bs-toggle="dropdown">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                    style="width: 34px; height: 34px; font-size: 0.8rem; font-weight: 600;">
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
                                <i class="bi bi-chevron-down text-muted small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i> Profile Settings
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Header -->
            @isset($header)
                <div class="page-header">
                    {{ $header }}
                </div>
            @endisset

            <!-- Page Content -->
            <div class="content-wrapper">
                {{ $slot }}
            </div>

        </div>
    </div>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop">
        <i class="bi bi-arrow-up"></i>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Modal auto-show
        let myModalEl = document.querySelector('[data-modal="1"]');
        if (myModalEl) {
            const myModal = new bootstrap.Modal(myModalEl);
            myModal.show();
        }

        // Mobile sidebar toggle
        const mobileToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (mobileToggle && sidebar) {
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('mobile-open');
            });
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 992 && 
                    sidebar.classList.contains('mobile-open') &&
                    !sidebar.contains(e.target) && 
                    !mobileToggle.contains(e.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            });
        }

        // Scroll to top functionality
        const scrollBtn = document.getElementById('scrollTop');
        if (scrollBtn) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollBtn.classList.add('visible');
                } else {
                    scrollBtn.classList.remove('visible');
                }
            });

            scrollBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    </script>

</body>
</html>