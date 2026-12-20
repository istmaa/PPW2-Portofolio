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
            <p class="micro-label">Contact Inbox</p>
            <h1 class="page-title">Messages</h1>
            <p class="page-subtitle">Incoming contact form submissions, newest first.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('contact') }}" class="btn btn-secondary">Open Contact Form</a>
        </div>
    </div>

    <div class="results-info-bar">
        <span>
            Total <strong>{{ $contacts->total() }}</strong> messages
            @if ($unreadCount > 0)
                <span class="badge-filter-active">{{ $unreadCount }} unread</span>
            @endif
        </span>
    </div>

    @if ($contacts->isEmpty())
        <div class="card empty-state">
            <h2>No messages yet</h2>
            <p class="card-text">Messages sent through <code>/contact</code> will appear here.</p>
        </div>
    @else
        <div class="admin-table-card">
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="col-num">#</th>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th class="col-date">Received</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Action</th>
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
                                <td>{{ $contact->subject ?: '(No Subject)' }}</td>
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
                                    <a href="{{ route('post.contacts.show', $contact) }}" class="btn btn-secondary btn-sm">Open</a>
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
                    Showing <strong>{{ $contacts->firstItem() }}</strong> &ndash; <strong>{{ $contacts->lastItem() }}</strong> of <strong>{{ $contacts->total() }}</strong> messages
                </span>
            </div>
            {{ $contacts->links() }}
        </div>
    @endif
@endsection
