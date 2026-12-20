@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="page-header">
        <p class="micro-label">Contact / Hubungi Saya</p>
        <h1 class="page-title">Let's Connect</h1>
        <p class="page-subtitle">
            Send a message about web projects, academic collaborations, or technical questions.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <div>
                <p class="alert-title">Message sent</p>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Please review the following fields:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="contact-grid">
        <aside class="card" aria-label="Direct contact information">
            <h2 class="card-title">Direct Channels</h2>
            <p class="card-text" style="margin-bottom: 1.15rem;">
                Prefer reaching out directly? You can find me through the links below.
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
                    <span class="info-label">Location</span>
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
            <form action="{{ route('contact.store') }}" method="POST" data-loading-text="Sending message...">
                @csrf

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Full Name <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Your name"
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
                            Email Address <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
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
                        Subject <span class="optional-mark">(optional)</span>
                    </label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        class="form-control @error('subject') is-invalid @enderror"
                        placeholder="What is this regarding?"
                        value="{{ old('subject') }}"
                    >
                    @error('subject')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">
                        Message <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        class="form-control @error('message') is-invalid @enderror"
                        placeholder="Write your message here (minimum 10 characters)..."
                        required
                    >{{ old('message') }}</textarea>
                    <small class="form-hint">Minimum 10 characters. Rate-limited to 3 messages per minute per IP.</small>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </div>
            </form>
        </div>
    </div>
@endsection
