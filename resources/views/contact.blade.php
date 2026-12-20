@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="page-header">
        <p class="micro-label">Contact / Hubungi Saya</p>
        <h1 class="page-title">Let's Connect</h1>
        <p class="page-subtitle">
            Kirim pesan seputar proyek web, kolaborasi kuliah, masukan teknis, atau sekadar menyapa.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <div>
                <p class="alert-title">Pesan terkirim</p>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Periksa kembali beberapa kolom berikut:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="contact-grid">
        <aside class="card" aria-label="Kontak langsung">
            <h2 class="card-title">Kontak Langsung</h2>
            <p class="card-text" style="margin-bottom: 1.15rem;">
                Selain lewat formulir di samping, kamu juga bisa menghubungi lewat tautan berikut.
            </p>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">
                        <a href="mailto:ulhaqhaydar@gmail.com" class="text-link">ulhaqhaydar@gmail.com</a>
                    </span>
                </li>
                <li class="info-item">
                    <span class="info-label">GitHub</span>
                    <span class="info-value">
                        <a href="https://github.com/istmaa" target="_blank" rel="noopener" class="text-link">github.com/istmaa</a>
                    </span>
                </li>
                <li class="info-item">
                    <span class="info-label">Domisili</span>
                    <span class="info-value">Yogyakarta, Indonesia</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Resume</span>
                    <span class="info-value">
                        <a href="{{ asset('files/Haydar-Istma-Ulhaq-CV.pdf') }}" target="_blank" rel="noopener" class="text-link">Download CV (PDF)</a>
                    </span>
                </li>
            </ul>
        </aside>

        <div class="form-card">
            <form action="{{ route('contact.store') }}" method="POST" data-loading-text="Mengirim pesan...">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Lengkap <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Nama kamu"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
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
                            placeholder="nama@contoh.com"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-top: 1.15rem;">
                    <label for="subject" class="form-label">
                        Subjek <span class="optional-mark">(opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        class="form-control @error('subject') is-invalid @enderror"
                        placeholder="Topik singkat pesanmu"
                        value="{{ old('subject') }}"
                    >
                    @error('subject')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">
                        Pesan <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        class="form-control @error('message') is-invalid @enderror"
                        placeholder="Tulis pesanmu di sini (minimal 10 karakter)..."
                        required
                    >{{ old('message') }}</textarea>
                    <small class="form-hint">Minimal 10 karakter. Dibatasi maksimal 3 pengiriman per menit untuk mencegah spam (Rate Limiting).</small>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
