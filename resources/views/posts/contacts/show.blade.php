@extends('layouts.app')

@section('title', 'Message Detail')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.contacts') }}">Messages</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $contact->subject ?: '(No Subject)' }}</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Contact Detail</p>
            <h1 class="page-title">{{ $contact->subject ?: '(No Subject)' }}</h1>
            <p class="page-subtitle">From {{ $contact->name }} ({{ $contact->email }}).</p>
        </div>
        <div class="header-actions">
            <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . ($contact->subject ?: 'Portfolio Message')) }}" class="btn btn-primary">Reply via Email</a>
            <a href="{{ route('post.contacts') }}" class="btn btn-secondary">Back to Messages</a>
        </div>
    </div>

    <div class="card">
        <ul class="info-list" style="margin-bottom: 1.5rem;">
            <li class="info-item">
                <span class="info-label">Sender</span>
                <span class="info-value">{{ $contact->name }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $contact->email }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Subject</span>
                <span class="info-value">{{ $contact->subject ?: '(No Subject)' }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Received At</span>
                <span class="info-value">{{ $contact->created_at->format('d M Y, H:i') }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Status</span>
                <span class="info-value">
                    @if ($contact->is_read)
                        <span class="badge-status badge-status-published">Sudah dibaca</span>
                    @else
                        <span class="badge-status badge-status-unread">Belum dibaca</span>
                    @endif
                </span>
            </li>
        </ul>

        <div>
            <h2 class="card-title" style="font-size: 1.05rem; margin-bottom: 0.65rem;">Message Body</h2>
            <div class="contact-message-body">{{ $contact->message }}</div>
        </div>
    </div>
@endsection
