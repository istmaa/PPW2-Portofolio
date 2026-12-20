@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <div class="contact-container">
        <div class="page-header">
            <h1 class="page-title">Hubungi Saya</h1>
            <p class="page-subtitle">
                Kirimkan pertanyaan, masukan, atau tawaran kolaborasi perkuliahan melalui formulir di bawah ini.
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
                    <p class="alert-title">Periksa kembali data yang Anda masukkan:</p>
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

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
                            placeholder="Nama lengkap Anda"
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
                            placeholder="email@example.com"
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
                        placeholder="Ringkasan topik pesan"
                        value="{{ old('subject') }}"
                    >
                    @error('subject')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">
                        Isi Pesan <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        class="form-control @error('message') is-invalid @enderror"
                        placeholder="Tuliskan pesan Anda di sini (minimal 10 karakter)..."
                        required
                    >{{ old('message') }}</textarea>
                    <small class="form-hint">Minimal 10 karakter. Formulir dibatasi maksimal 3 kiriman per menit.</small>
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
