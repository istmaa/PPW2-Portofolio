<x-guest-layout>
    <x-slot:title>Confirm Password</x-slot>

    <div class="page-header">
        <p class="micro-label">Security Check</p>
        <h1 class="page-title">Confirm Password</h1>
        <p class="page-subtitle">This is a protected area. Please confirm your password before continuing.</p>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('password.confirm') }}" data-loading-text="Confirming...">
            @csrf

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
                    autocomplete="current-password"
                    placeholder="Enter your password"
                >
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-block">Confirm</button>
            </div>
        </form>
    </div>
</x-guest-layout>
