<x-guest-layout>
    <x-slot:title>Konfirmasi Kata Sandi</x-slot>

    <div class="page-header">
        <h1 class="page-title">Konfirmasi Kata Sandi</h1>
        <p class="page-subtitle">Area ini dilindungi. Konfirmasikan kata sandi Anda sebelum melanjutkan.</p>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('password.confirm') }}" data-loading-text="Memeriksa...">
            @csrf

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
                    placeholder="Masukkan kata sandi Anda"
                >
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-block">Konfirmasi</button>
            </div>
        </form>
    </div>
</x-guest-layout>
