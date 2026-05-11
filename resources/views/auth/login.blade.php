<style>
    /* Login page specific styling */
    .login-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }

    .login-card {
        background: white;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        overflow: hidden;
        max-width: 420px;
        width: 100%;
    }

    .login-header {
        background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .login-header::before {
        content: '🏥';
        position: absolute;
        top: -20px;
        right: -20px;
        font-size: 100px;
        opacity: 0.1;
    }

    .login-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -1px;
    }

    .login-header p {
        font-size: 0.95rem;
        opacity: 0.95;
        margin: 0;
    }

    .login-icon {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .login-body {
        padding: 2.5rem 2rem;
    }

    .login-form-group {
        margin-bottom: 1.5rem;
    }

    .login-form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .login-form-group input[type="email"],
    .login-form-group input[type="password"] {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 1rem;
        transition: all 0.2s ease;
    }

    .login-form-group input[type="email"]:focus,
    .login-form-group input[type="password"]:focus {
        outline: none;
        border-color: #DC2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        background: white;
    }

    .login-submit {
        background: #DC2626;
        color: white;
        border: none;
        padding: 0.875rem 1.5rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 0.375rem;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .login-submit:hover {
        background: #B91C1C;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }

    .login-submit:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
    }

    .login-links {
        text-align: center;
        font-size: 0.85rem;
        margin-top: 1.5rem;
    }

    .login-links a {
        color: #DC2626;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .login-links a:hover {
        color: #B91C1C;
        text-decoration: underline;
    }

    .login-footer {
        background: #f8f8f8;
        padding: 1.5rem 2rem;
        text-align: center;
        border-top: 1px solid #e5e7eb;
    }

    .login-footer p {
        font-size: 0.85rem;
        color: #666;
        margin: 0;
    }

    .login-footer a {
        color: #DC2626;
        text-decoration: none;
        font-weight: 600;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    /* Form validation error styling */
    .is-invalid {
        border-color: #DC2626 !important;
    }

    .invalid-feedback {
        color: #DC2626;
        font-size: 0.8rem;
        margin-top: 0.25rem;
        display: block;
    }
</style>

<x-guest-layout>
    <div class="login-container">
        <div class="login-card">

            {{-- Card Header with Branding --}}
            <div class="login-header">
                <div class="login-icon">🏥</div>
                <h1>Appointmed</h1>
                <p>Book Your Medical Appointment</p>
            </div>

            <div class="login-body">

                {{-- Session Status --}}
                <x-auth-session-status class="mb-3" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="login-form-group">
                        <label for="email">Email Address</label>
                        <x-text-input id="email"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      :class="$errors->get('email') ? 'is-invalid' : ''"
                                      required
                                      autofocus
                                      autocomplete="username"
                                      placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" />
                    </div>

                    {{-- Password --}}
                    <div class="login-form-group">
                        <label for="password">Password</label>
                        <x-text-input id="password"
                                      type="password"
                                      name="password"
                                      :class="$errors->get('password') ? 'is-invalid' : ''"
                                      required
                                      autocomplete="current-password"
                                      placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" />
                    </div>

                    {{-- Remember Me --}}
                    <div class="login-form-group">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="remember"
                                   id="remember_me"
                                   {{ old('remember') ? 'checked' : '' }}
                                   style="width: 18px; height: 18px; cursor: pointer;">
                            <label for="remember_me" style="margin: 0; font-weight: 400; cursor: pointer;">
                                Remember me
                            </label>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="login-submit">
                        Log In
                    </button>

                    {{-- Forgot Password & Links --}}
                    <div class="login-links">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">Forgot your password?</a>
                        @endif
                    </div>

                </form>
            </div>

            {{-- Card Footer --}}
            <div class="login-footer">
                <p>
                    Don't have an account?
                    <a href="{{ route('register') }}">Register here</a>
                </p>
            </div>

        </div>
    </div>

</x-guest-layout>