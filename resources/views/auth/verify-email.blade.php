<x-guest-layout>
    <x-slot:title>Verifikasi Email</x-slot>

    <div class="page-header">
        <h1 class="page-title">Verifikasi Alamat Email</h1>
        <p class="page-subtitle">Periksa kotak masuk email Anda dan klik tautan verifikasi yang telah dikirimkan.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success" role="status">
            <span>Tautan verifikasi baru telah dikirim ke alamat email akun Anda.</span>
        </div>
    @endif

    <div class="form-card">
        <p class="card-text" style="margin-bottom: 1.25rem;">
            Jika email belum diterima, Anda dapat mengirim ulang tautan verifikasi melalui tombol berikut.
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
