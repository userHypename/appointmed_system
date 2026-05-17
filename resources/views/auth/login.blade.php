<style>
    /* Login page specific styling - Matching Dashboard Design */
    .login-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f5c8e 0%, #0a4166 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        position: relative;
        overflow: hidden;
    }

    /* Subtle medical pattern */
    .login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
        pointer-events: none;
    }

    .login-card {
        background: var(--white, #ffffff);
        border: none;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 8px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        max-width: 440px;
        width: 100%;
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.2);
    }

    .login-header {
        background: linear-gradient(135deg, #0f5c8e 0%, #0a4166 100%);
        color: white;
        padding: 2rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .login-header::after {
        content: '';
        position: absolute;
        bottom: -30px;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        border-radius: 30px 30px 0 0;
    }

    .login-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        margin-bottom: 1rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .login-icon svg {
        width: 36px;
        height: 36px;
    }

    .login-header h1 {
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .login-header p {
        font-size: 0.85rem;
        opacity: 0.9;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }

    .login-body {
        padding: 2.5rem 2rem 2rem;
        background: white;
    }

    .login-form-group {
        margin-bottom: 1.5rem;
    }

    .login-form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #4a5568;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Inter', sans-serif;
    }

    .login-form-group input[type="email"],
    .login-form-group input[type="password"] {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: #fafbfc;
        font-family: 'Inter', sans-serif;
    }

    .login-form-group input[type="email"]:focus,
    .login-form-group input[type="password"]:focus {
        outline: none;
        border-color: #0f5c8e;
        background: white;
        box-shadow: 0 0 0 4px rgba(15, 92, 142, 0.1);
    }

    .login-form-group input::placeholder {
        color: #a0aec0;
        font-size: 0.9rem;
    }

    /* Checkbox styling */
    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .checkbox-wrapper input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0f5c8e;
    }

    .checkbox-wrapper label {
        margin: 0;
        font-weight: 400;
        cursor: pointer;
        text-transform: none;
        letter-spacing: normal;
        font-size: 0.85rem;
        color: #4a5568;
    }

    .login-submit {
        background: linear-gradient(135deg, #0f5c8e 0%, #0a4166 100%);
        color: white;
        border: none;
        padding: 0.875rem 1.5rem;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 12px;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
    }

    .login-submit::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .login-submit:hover::before {
        width: 300px;
        height: 300px;
    }

    .login-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 92, 142, 0.4);
        background: linear-gradient(135deg, #0a4166 0%, #083252 100%);
    }

    .login-submit:active {
        transform: translateY(0);
    }

    .login-links {
        text-align: center;
        font-size: 0.85rem;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
    }

    .login-links a {
        color: #0f5c8e;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s ease;
        font-family: 'Inter', sans-serif;
    }

    .login-links a:hover {
        color: #0a4166;
        text-decoration: underline;
    }

    .login-footer {
        background: #f7fafc;
        padding: 1.25rem 2rem;
        text-align: center;
        border-top: 1px solid #e2e8f0;
    }

    .login-footer p {
        font-size: 0.85rem;
        color: #4a5568;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }

    .login-footer a {
        color: #0f5c8e;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .login-footer a:hover {
        color: #0a4166;
        text-decoration: underline;
    }

    /* Alert/Session Status Styling */
    .alert-success {
        background: #e6f4ef;
        border-left: 4px solid #2e7d5e;
        color: #145c3e;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
        font-family: 'Inter', sans-serif;
    }

    /* Form validation error styling */
    .is-invalid {
        border-color: #dc2626 !important;
        background: #fef0ef !important;
    }

    .invalid-feedback {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.5rem;
        display: block;
        font-family: 'Inter', sans-serif;
    }

    /* Responsive adjustments */
    @media (max-width: 480px) {
        .login-card {
            max-width: 95%;
        }
        
        .login-body {
            padding: 1.75rem 1.5rem;
        }
        
        .login-header {
            padding: 1.5rem 1.5rem;
        }
        
        .login-header h1 {
            font-size: 1.5rem;
        }
        
        .login-icon {
            width: 55px;
            height: 55px;
        }
        
        .login-icon svg {
            width: 28px;
            height: 28px;
        }
    }

    /* Animation */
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

    .login-card {
        animation: fadeInUp 0.5s ease-out;
    }

    /* Password hint styling */
    .password-hint {
        font-size: 0.7rem;
        color: #718096;
        margin-top: 0.5rem;
        display: block;
    }
</style>

<x-guest-layout>
    <div class="login-container">
        <div class="login-card">

            {{-- Card Header with Branding --}}
            <div class="login-header">
                <div class="login-icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 12V22" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 7L12 12L22 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h1>AppointMed</h1>
                <p>Healthcare Appointment System</p>
            </div>

            <div class="login-body">

                {{-- Session Status --}}
                @if(session('status'))
                    <div class="alert-success">
                        <i class="bi bi-check-circle-fill me-2" style="font-size: 0.8rem;"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="login-form-group">
                        <label for="email">Email Address</label>
                        <input id="email"
                              type="email"
                              name="email"
                              value="{{ old('email') }}"
                              class="@error('email') is-invalid @enderror"
                              required
                              autofocus
                              autocomplete="username"
                              placeholder="doctor@example.com" />
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="login-form-group">
                        <label for="password">Password</label>
                        <input id="password"
                              type="password"
                              name="password"
                              class="@error('password') is-invalid @enderror"
                              required
                              autocomplete="current-password"
                              placeholder="Enter your password" />
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="password-hint">
                            <i class="bi bi-shield-lock me-1"></i> Secure login
                        </small>
                    </div>

                    {{-- Remember Me --}}
                    <div class="login-form-group">
                        <label class="checkbox-wrapper">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="remember"
                                   id="remember_me"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember_me">
                                Remember this device
                            </label>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="login-submit">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In to Dashboard
                    </button>

                    {{-- Forgot Password & Links --}}
                    <div class="login-links">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                <i class="bi bi-key me-1"></i> Forgot your password?
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            {{-- Card Footer --}}
            <div class="login-footer">
                <p>
                    <i class="bi bi-person-plus me-1"></i>
                    Don't have an account?
                    <a href="{{ route('register') }}">Create an account</a>
                </p>
            </div>

        </div>
    </div>
</x-guest-layout>