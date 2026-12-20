<x-guest-layout>
    <x-slot:title>Login</x-slot>

    <div class="page-header">
        <p class="micro-label">HQ Admin Access</p>
        <h1 class="page-title">Login</h1>
        <p class="page-subtitle">Masuk dengan akunmu untuk mengelola proyek, pesan masuk, dan konten portofolio.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('login') }}" data-loading-text="Memproses login...">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">
                    Alamat Email <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@contoh.com"
                >
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    Kata Sandi <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                >
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1.25rem; font-size: 0.9rem;">
                <label for="remember_me" style="display: inline-flex; align-items: center; gap: 0.5rem; min-height: 44px; cursor: pointer; color: var(--ink);">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        style="width: 1.1rem; height: 1.1rem; accent-color: var(--accent); cursor: pointer;"
                    >
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-link">Lupa kata sandi?</a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
</x-guest-layout>
