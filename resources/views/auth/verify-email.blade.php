<x-guest-layout>
    <x-slot:title>Verifikasi Email</x-slot>

    <div class="page-header">
        <p class="micro-label">Verifikasi Akun</p>
        <h1 class="page-title">Verifikasi Alamat Email</h1>
        <p class="page-subtitle">Silakan verifikasi alamat emailmu menggunakan tautan yang telah dikirim ke kotak masuk.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success" role="status">
            <span>Tautan verifikasi baru telah dikirim ke alamat emailmu.</span>
        </div>
    @endif

    <div class="form-card">
        <p class="card-text" style="margin-bottom: 1.25rem;">
            Belum menerima email verifikasi? Kirim ulang tautan baru melalui tombol di bawah ini.
        </p>

        <div class="btn-group" style="justify-content: space-between; margin-top: 0;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Kirim Ulang Verifikasi</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        </div>
    </div>
</x-guest-layout>
