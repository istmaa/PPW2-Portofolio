<x-guest-layout>
    <x-slot:title>Daftar Akun</x-slot>

    <div class="page-header">
        <h1 class="page-title">Daftar Akun</h1>
        <p class="page-subtitle">Buat akun baru untuk mengakses halaman yang memerlukan autentikasi.</p>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('register') }}" data-loading-text="Mendaftarkan akun...">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">
                    Nama Lengkap <span class="required-mark" aria-hidden="true">*</span>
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
                    placeholder="Nama lengkap Anda"
                >
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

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
                    autocomplete="username"
                    placeholder="email@example.com"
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
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                >
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Kata Sandi <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                >
                @error('password_confirmation')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group" style="justify-content: space-between;">
                <a href="{{ route('login') }}" class="text-link">Sudah punya akun? Login</a>
                <button type="submit" class="btn btn-primary">Daftar</button>
            </div>
        </form>
    </div>
</x-guest-layout>
