<x-guest-layout>
    <x-slot:title>Verify Email</x-slot>

    <div class="page-header">
        <p class="micro-label">Account Verification</p>
        <h1 class="page-title">Verify Email Address</h1>
        <p class="page-subtitle">Please verify your email address using the link sent to your inbox.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success" role="status">
            <span>A new verification link has been sent to your email address.</span>
        </div>
    @endif

    <div class="form-card">
        <p class="card-text" style="margin-bottom: 1.25rem;">
            Did not receive the email? Request a fresh verification link below.
        </p>

        <div class="btn-group" style="justify-content: space-between; margin-top: 0;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Resend Verification</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        </div>
    </div>
</x-guest-layout>
