<x-guest-layout>
    <div class="mb-3 text-muted" style="font-size: 14px;">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-3 text-success" style="font-size: 14px;">
            <strong>
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </strong>
        </div>
    @endif

    <div class="mt-3 d-flex align-items-center justify-content-between gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button class="py-2" style="font-size: 14px;">
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-link text-secondary" style="font-size: 14px;">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
