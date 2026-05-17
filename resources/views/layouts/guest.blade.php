{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AppointMed - {{ config('app.name', 'Healthcare Appointment System') }}</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ===== FULL SCREEN PROFESSIONAL DESIGN ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            width: 100%;
            background: #0f5c8e;
            position: relative;
            overflow-x: hidden;
        }

        /* Full screen split layout */
        .login-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Side - Hero Section (Medical Theme) */
        .hero-section {
            flex: 1;
            background: linear-gradient(135deg, #0f5c8e 0%, #0a4166 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            overflow: hidden;
        }

        /* Decorative medical pattern */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M50 50v-5h-3v5h-5v3h5v5h3v-5h5v-3h-5zm0-40V5h-3v5h-5v3h5v5h3v-5h5V10h-5zM10 50v-5H7v5H2v3h5v5h3v-5h5v-3h-5zM10 10V5H7v5H2v3h5v5h3v-5h5V10h-5z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            background-repeat: repeat;
            opacity: 0.3;
        }

        /* Animated circles for medical feel */
        .hero-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -150px;
            right: -150px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 500px;
            text-align: left;
        }

        .hero-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2rem;
        }

        .hero-logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.15);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .hero-logo-icon i {
            font-size: 28px;
            color: white;
        }

        .hero-logo-text h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .hero-logo-text p {
            font-size: 0.75rem;
            opacity: 0.8;
            margin: 0;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero-description {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .hero-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
        }

        .feature-item i {
            width: 24px;
            font-size: 1.1rem;
        }

        /* Right Side - Login Form */
        .form-section {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow-y: auto;
        }

        .login-card {
            max-width: 420px;
            width: 100%;
            padding: 2rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a2c3e;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            font-size: 0.85rem;
            color: #6c7a8a;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c7a8a;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1rem;
            z-index: 2;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            background: #fafbfc;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #0f5c8e;
            background: white;
            box-shadow: 0 0 0 3px rgba(15, 92, 142, 0.1);
        }

        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-label input {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #0f5c8e;
        }

        .checkbox-label span {
            font-size: 0.8rem;
            color: #4a5568;
        }

        .forgot-link {
            font-size: 0.8rem;
            color: #0f5c8e;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-login {
            width: 100%;
            padding: 12px 24px;
            background: linear-gradient(135deg, #0f5c8e 0%, #0a4166 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 92, 142, 0.3);
            background: linear-gradient(135deg, #0a4166 0%, #083e5c 100%);
        }

        /* Register Link */
        .register-section {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .register-section p {
            font-size: 0.85rem;
            color: #4a5568;
        }

        .register-section a {
            color: #0f5c8e;
            text-decoration: none;
            font-weight: 600;
        }

        .register-section a:hover {
            text-decoration: underline;
        }

        /* Alert Messages */
        .alert-custom {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success-custom {
            background: #e6f4ef;
            border-left: 4px solid #2e7d5e;
            color: #145c3e;
        }

        .alert-error-custom {
            background: #fef0ef;
            border-left: 4px solid #dc2626;
            color: #b91c1c;
        }

        /* Invalid feedback */
        .is-invalid {
            border-color: #dc2626 !important;
            background: #fef0ef !important;
        }

        .invalid-feedback {
            color: #dc2626;
            font-size: 0.7rem;
            margin-top: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero-section {
                display: none;
            }
            .form-section {
                flex: none;
                width: 100%;
            }
            .login-card {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .form-section {
                padding: 1rem;
            }
            .form-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        {{-- Left Side - Hero Section --}}
        <div class="hero-section">
            <div class="hero-content">
                <div class="hero-logo">
                    <div class="hero-logo-icon">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div class="hero-logo-text">
                        <h2>AppointMed</h2>
                        <p>Healthcare System</p>
                    </div>
                </div>
                <h1 class="hero-title">
                    Quality Healthcare<br>
                    At Your Fingertips
                </h1>
                <p class="hero-description">
                    Manage appointments, access medical records, and connect with healthcare providers seamlessly.
                </p>
                <div class="hero-features">
                    <div class="feature-item">
                        <i class="bi bi-calendar-check-fill"></i>
                        <span>Easy Appointment Scheduling</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-file-earmark-medical-fill"></i>
                        <span>Digital Medical Records</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Secure & HIPAA Compliant</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Side - Login Form --}}
        <div class="form-section">
            <div class="login-card">
                <div class="form-header">
                    <h1>Welcome Back</h1>
                    <p>Sign in to your account to continue</p>
                </div>

                {{-- Session Status --}}
                @if(session('status'))
                    <div class="alert-custom alert-success-custom">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Error Messages --}}
                @if($errors->any())
                    <div class="alert-custom alert-error-custom">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input id="email"
                                  type="email"
                                  name="email"
                                  value="{{ old('email') }}"
                                  class="form-control-custom @error('email') is-invalid @enderror"
                                  required
                                  autofocus
                                  placeholder="doctor@example.com">
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock"></i>
                            <input id="password"
                                  type="password"
                                  name="password"
                                  class="form-control-custom @error('password') is-invalid @enderror"
                                  required
                                  placeholder="Enter your password">
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Sign In
                    </button>

                    {{-- Register Link --}}
                    <div class="register-section">
                        <p>Don't have an account? <a href="{{ route('register') }}">Create an account</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>