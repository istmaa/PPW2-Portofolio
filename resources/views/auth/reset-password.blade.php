<x-guest-layout>
    <x-slot:title>Reset Password</x-slot>

    <div class="page-header">
        <p class="micro-label">Pemulihan Akun</p>
        <h1 class="page-title">Atur Ulang Kata Sandi</h1>
        <p class="page-subtitle">Buat kata sandi baru untuk akunmu.</p>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('password.store') }}" data-loading-text="Memperbarui kata sandi...">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="form-group">
                <label for="email" class="form-label">
                    Alamat Email <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                >
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    Kata Sandi Baru <span class="required-mark" aria-hidden="true">*</span>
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
                    Konfirmasi Kata Sandi Baru <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                >
                @error('password_confirmation')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-block">Simpan Kata Sandi Baru</button>
            </div>
        </form>
    </div>
</x-guest-layout>
