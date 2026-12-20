<x-guest-layout>
    <x-slot:title>Reset Password</x-slot>

    <div class="page-header">
        <p class="micro-label">Pemulihan Akun</p>
        <h1 class="page-title">Lupa Kata Sandi</h1>
        <p class="page-subtitle">Masukkan alamat email akunmu dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('password.email') }}" data-loading-text="Mengirim tautan...">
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
                    autocomplete="email"
                    placeholder="nama@contoh.com"
                >
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="btn-group" style="justify-content: space-between;">
                <a href="{{ route('login') }}" class="btn btn-secondary">Kembali ke Login</a>
                <button type="submit" class="btn btn-primary">Kirim Tautan Reset</button>
            </div>
        </form>
    </div>
</x-guest-layout>
