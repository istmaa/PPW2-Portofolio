<x-guest-layout>
    <x-slot:title>Register</x-slot>

    <div class="page-header">
        <p class="micro-label">Create Account</p>
        <h1 class="page-title">Register</h1>
        <p class="page-subtitle">Create a new account to access authenticated routes.</p>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('register') }}" data-loading-text="Creating account...">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">
                    Full Name <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Your name"
                >
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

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
                    autocomplete="username"
                    placeholder="you@example.com"
                >
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    Password <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                    placeholder="Minimum 8 characters"
                >
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">
                    Confirm Password <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                    placeholder="Repeat password"
                >
                @error('password_confirmation')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group" style="justify-content: space-between;">
                <a href="{{ route('login') }}" class="text-link">Already registered? Login</a>
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
    </div>
</x-guest-layout>
