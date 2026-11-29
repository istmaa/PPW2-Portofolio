@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Dashboard Admin</h1>
            <p class="page-subtitle">Ringkasan data proyek, kategori, pesan masuk, cache, dan antrean queue.</p>
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Manage Projects</a>
            <a href="{{ route('post.contacts') }}" class="btn btn-primary">Lihat Messages</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="stat-grid">
        <x-stat-card
            title="Total Projects"
            :value="$totalProjects"
            subtitle="Seluruh data proyek"
            color="blue"
            :href="route('post.projects')"
        />

        <x-stat-card
            title="Published"
            :value="$publishedProjects"
            subtitle="Tampil di halaman publik"
            color="green"
            :href="route('post.projects', ['status' => 'published'])"
        />

        <x-stat-card
            title="Draft"
            :value="$draftProjects"
            subtitle="Belum dipublikasikan"
            color="amber"
            :href="route('post.projects', ['status' => 'draft'])"
        />

        <x-stat-card
            title="Categories"
            :value="$totalCategories"
            subtitle="Kategori proyek API"
            color="slate"
        />

        <x-stat-card
            title="Messages"
            :value="$totalMessages"
            subtitle="Total pesan masuk"
            color="indigo"
            :href="route('post.contacts')"
        />

        <x-stat-card
            title="Unread Messages"
            :value="$unreadMessages"
            subtitle="Pesan belum dibaca"
            color="rose"
            :href="route('post.contacts')"
        />
    </div>

    <div class="monitoring-grid">
        <div class="monitoring-card">
            <div class="monitoring-card-header">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0.15rem;">Monitoring Cache</h2>
                    <p class="card-text" style="font-size: 0.84rem;">Status key cache portofolio melalui <code>Cache::has()</code>.</p>
                </div>
                <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="key" value="all">
                    <button type="submit" class="btn btn-secondary btn-sm">Bersihkan Semua</button>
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
                            <button type="submit" class="btn btn-secondary btn-sm">Bersihkan</button>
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
                            <button type="submit" class="btn btn-secondary btn-sm">Bersihkan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="monitoring-card-footer">
                <a href="{{ route('post.experiences.index') }}" class="btn btn-secondary btn-sm">Kelola Experiences</a>
                <a href="{{ route('post.educations.index') }}" class="btn btn-secondary btn-sm">Kelola Educations</a>
            </div>
        </div>

        <div class="monitoring-card">
            <div class="monitoring-card-header">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0.15rem;">Monitoring Queue</h2>
                    <p class="card-text" style="font-size: 0.84rem;">Jumlah antrean aktual dari tabel <code>jobs</code> dan <code>failed_jobs</code>.</p>
                </div>
                <span class="tag">{{ config('queue.default') }}</span>
            </div>

            <div class="queue-metrics-grid">
                <div class="queue-metric-box queue-metric-pending">
                    <span class="stat-card-title">Pending Jobs</span>
                    <span class="stat-card-value">{{ $pendingJobs }}</span>
                    <span class="stat-card-subtitle">Menunggu diproses worker</span>
                </div>

                <div class="queue-metric-box queue-metric-failed">
                    <span class="stat-card-title">Failed Jobs</span>
                    <span class="stat-card-value">{{ $failedJobs }}</span>
                    <span class="stat-card-subtitle">Gagal setelah retry</span>
                </div>
            </div>

            <div class="monitoring-card-footer" style="justify-content: space-between;">
                <span class="card-text" style="font-size: 0.8rem;">
                    Worker: <code>php artisan queue:work</code>
                </span>
                <span class="card-text" style="font-size: 0.8rem;">
                    Failed: <code>php artisan queue:failed</code>
                </span>
            </div>
        </div>
    </div>

    <div class="admin-table-card" style="margin-top: 1.75rem;">
        <div class="admin-table-card-header">
            <div>
                <h2 class="card-title" style="margin-bottom: 0.15rem;">Pesan Terbaru</h2>
                <p class="card-text" style="font-size: 0.85rem;">Lima pesan terakhir yang dikirim melalui formulir kontak.</p>
            </div>
            <a href="{{ route('post.contacts') }}" class="btn btn-secondary btn-sm">Semua Pesan</a>
        </div>

        @if ($recentContacts->isEmpty())
            <div style="padding: 1.35rem;">
                <p class="card-text" style="color: var(--color-text-muted);">Belum ada pesan masuk.</p>
            </div>
        @else
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentContacts as $contact)
                            <tr>
                                <td>
                                    <div class="admin-project-info">
                                        <span class="admin-project-title">{{ $contact->name }}</span>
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
        @endif
    </div>

@endsection
