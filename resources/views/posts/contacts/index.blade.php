@extends('layouts.app')

@section('title', 'Messages')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Messages</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Kotak Masuk Contact</p>
            <h1 class="page-title">Messages</h1>
            <p class="page-subtitle">Daftar pesan yang dikirim pengunjung lewat halaman Contact, diurutkan dari yang terbaru.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('contact') }}" class="btn btn-secondary">Buka Halaman Contact</a>
        </div>
    </div>

    <div class="results-info-bar">
        <span>
            Total <strong>{{ $contacts->total() }}</strong> pesan
            @if ($unreadCount > 0)
                <span class="badge-filter-active">{{ $unreadCount }} belum dibaca</span>
            @endif
        </span>
    </div>

    @if ($contacts->isEmpty())
        <div class="card empty-state">
            <h2>Belum ada pesan masuk</h2>
            <p class="card-text">Pesan yang dikirim melalui <code>/contact</code> akan muncul di daftar ini.</p>
        </div>
    @else
        <div class="admin-table-card">
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="col-num">#</th>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th class="col-date">Waktu Kirim</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr class="{{ ! $contact->is_read ? 'row-unread' : '' }}">
                                <td class="col-num">
                                    <span class="admin-row-num">{{ $contacts->firstItem() + $loop->index }}</span>
                                </td>
                                <td>
                                    <div class="admin-project-info">
                                        <a href="{{ route('post.contacts.show', $contact) }}" class="admin-project-title">
                                            {{ $contact->name }}
                                        </a>
                                        <span class="admin-project-desc">{{ $contact->email }}</span>
                                    </div>
                                </td>
                                <td>{{ $contact->subject ?: '(Tanpa Subjek)' }}</td>
                                <td class="col-date">
                                    <span class="project-date">{{ $contact->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="col-status">
                                    @if ($contact->is_read)
                                        <span class="badge-status badge-status-published">Sudah dibaca</span>
                                    @else
                                        <span class="badge-status badge-status-unread">Belum dibaca</span>
                                    @endif
                                </td>
                                <td class="col-actions">
                                    <a href="{{ route('post.contacts.show', $contact) }}" class="btn btn-secondary btn-sm">Buka</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pagination-wrapper">
            <div class="pagination-summary">
                <span>
                    Menampilkan <strong>{{ $contacts->firstItem() }}</strong> &ndash; <strong>{{ $contacts->lastItem() }}</strong> dari <strong>{{ $contacts->total() }}</strong> pesan
                </span>
            </div>
            {{ $contacts->links() }}
        </div>
    @endif
@endsection
