<x-guest-layout>
    <x-slot:title>Forgot Password</x-slot>

    <div class="page-header">
        <p class="micro-label">Account Recovery</p>
        <h1 class="page-title">Forgot Password</h1>
        <p class="page-subtitle">Enter your email address and we will send a password reset link.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('password.email') }}" data-loading-text="Sending reset link...">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">
                    Email Address <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="you@example.com"
                >
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group" style="justify-content: space-between;">
                <a href="{{ route('login') }}" class="btn btn-secondary">Back to Login</a>
                <button type="submit" class="btn btn-primary">Send Reset Link</button>
            </div>
        </form>
    </div>
</x-guest-layout>
