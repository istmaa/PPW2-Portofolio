@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">HQ Admin Workspace</p>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Overview of projects, categories, inbox messages, database cache, and queue workers.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Manage Projects</a>
            <a href="{{ route('post.contacts') }}" class="btn btn-primary">Open Messages</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <section aria-label="Core metrics">
        <div class="stat-grid">
            <x-stat-card
                title="Total Projects"
                :value="$totalProjects"
                subtitle="All active records"
                color="blue"
                :href="route('post.projects')"
            />

            <x-stat-card
                title="Published"
                :value="$publishedProjects"
                subtitle="Visible publicly"
                color="green"
                :href="route('post.projects', ['status' => 'published'])"
            />

            <x-stat-card
                title="Draft"
                :value="$draftProjects"
                subtitle="Admin only"
                color="amber"
                :href="route('post.projects', ['status' => 'draft'])"
            />

            <x-stat-card
                title="Categories"
                :value="$totalCategories"
                subtitle="API categories"
                color="slate"
            />

            <x-stat-card
                title="Messages"
                :value="$totalMessages"
                subtitle="Contact inbox"
                color="indigo"
                :href="route('post.contacts')"
            />

            <x-stat-card
                title="Unread Messages"
                :value="$unreadMessages"
                subtitle="Needs review"
                color="rose"
                :href="route('post.contacts')"
            />
        </div>
    </section>

    <section class="monitoring-grid" aria-label="Cache and queue monitoring">
        <div class="monitoring-card">
            <div class="monitoring-card-header">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0.15rem;">Monitoring Cache</h2>
                    <p class="card-text" style="font-size: 0.85rem;">Live key status via <code>Cache::has()</code>.</p>
                </div>
                <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;" data-loading-text="Clearing...">
                    @csrf
                    <input type="hidden" name="key" value="all">
                    <button type="submit" class="btn btn-secondary btn-sm">Clear All</button>
                </form>
            </div>

            <div class="monitoring-list">
                <div class="monitoring-row">
                    <div>
                        <div class="monitoring-label">Cache Experiences</div>
                        <div class="monitoring-key"><code>portfolio.experiences</code></div>
                    </div>
                    <div class="monitoring-row-actions">
                        @if ($cacheExperiences)
                            <span class="badge-status badge-status-published">Tersedia</span>
                        @else
                            <span class="badge-status badge-status-draft">Kosong</span>
                        @endif
                        <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="key" value="experiences">
                            <button type="submit" class="btn btn-secondary btn-sm">Clear</button>
                        </form>
                    </div>
                </div>

                <div class="monitoring-row">
                    <div>
                        <div class="monitoring-label">Cache Educations</div>
                        <div class="monitoring-key"><code>portfolio.educations</code></div>
                    </div>
                    <div class="monitoring-row-actions">
                        @if ($cacheEducations)
                            <span class="badge-status badge-status-published">Tersedia</span>
                        @else
                            <span class="badge-status badge-status-draft">Kosong</span>
                        @endif
                        <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="key" value="educations">
                            <button type="submit" class="btn btn-secondary btn-sm">Clear</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="monitoring-card-footer">
                <a href="{{ route('post.experiences.index') }}" class="btn btn-secondary btn-sm">Manage Experience</a>
                <a href="{{ route('post.educations.index') }}" class="btn btn-secondary btn-sm">Manage Education</a>
            </div>
        </div>

        <div class="monitoring-card">
            <div class="monitoring-card-header">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0.15rem;">Monitoring Queue</h2>
                    <p class="card-text" style="font-size: 0.85rem;">Actual row counts from <code>jobs</code> and <code>failed_jobs</code>.</p>
                </div>
                <span class="tag">{{ config('queue.default') }}</span>
            </div>

            <div class="queue-metrics-grid">
                <div class="queue-metric-box queue-metric-pending">
                    <span class="stat-card-title">Pending Jobs</span>
                    <span class="stat-card-value">{{ $pendingJobs }}</span>
                    <span class="stat-card-subtitle">Waiting for worker</span>
                </div>

                <div class="queue-metric-box queue-metric-failed">
                    <span class="stat-card-title">Failed Jobs</span>
                    <span class="stat-card-value">{{ $failedJobs }}</span>
                    <span class="stat-card-subtitle">Failed after retries</span>
                </div>
            </div>

            <div class="monitoring-card-footer" style="justify-content: space-between;">
                <span class="card-text" style="font-size: 0.82rem;">
                    Worker: <code>php artisan queue:work</code>
                </span>
                <span class="card-text" style="font-size: 0.82rem;">
                    Failed: <code>php artisan queue:failed</code>
                </span>
            </div>
        </div>
    </section>

    <section class="admin-table-card" style="margin-top: 1.75rem;" aria-labelledby="recent-contacts-heading">
        <div class="admin-table-card-header">
            <div>
                <h2 id="recent-contacts-heading" class="card-title" style="margin-bottom: 0.15rem;">Recent Messages</h2>
                <p class="card-text" style="font-size: 0.86rem;">Latest five submissions from the contact form.</p>
            </div>
            <a href="{{ route('post.contacts') }}" class="btn btn-secondary btn-sm">All Messages</a>
        </div>

        @if ($recentContacts->isEmpty())
            <div class="empty-state">
                <h3>No messages yet</h3>
                <p class="card-text">Messages sent through <code>/contact</code> will appear here.</p>
            </div>
        @else
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th class="col-date">Received</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentContacts as $contact)
                            <tr class="{{ ! $contact->is_read ? 'row-unread' : '' }}">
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
        @endif
    </section>
@endsection
