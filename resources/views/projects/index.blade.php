@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Katalog Proyek</h1>
            <p class="page-subtitle">
                Arsip proyek perkuliahan dan eksplorasi pengembangan perangkat lunak yang telah dipublikasikan.
            </p>
        </div>

        @auth
            @if (Auth::user()->role === 'admin')
                <div class="header-actions">
                    <a href="{{ route('post.projects') }}" class="btn btn-secondary">Kelola di Admin</a>
                    <a href="{{ route('projects.trash') }}" class="btn btn-secondary">Trash</a>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project</a>
                </div>
            @endif
        @endauth
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="projects-toolbar">
        <form action="{{ route('projects.index') }}" method="GET" class="projects-filter-form">
            <div class="filter-group filter-group-search">
                <label for="search" class="filter-label">Pencarian</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari judul atau deskripsi proyek..."
                    class="form-control"
                >
            </div>

            <div class="filter-group filter-group-select">
                <label for="technology" class="filter-label">Teknologi</label>
                <select name="technology" id="technology" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Teknologi</option>
                    @foreach ($technologies as $tech)
                        <option value="{{ $tech }}" {{ $technology === $tech ? 'selected' : '' }}>
                            {{ $tech }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group filter-group-select">
                <label for="sort" class="filter-label">Urutkan</label>
                <select name="sort" id="sort" class="form-control" onchange="this.form.submit()">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            <div class="filter-group filter-group-sm">
                <label for="per_page" class="filter-label">Per Halaman</label>
                <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($search || $technology || ($sort && $sort !== 'newest') || $perPage != 10)
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="results-info-bar">
        <span>
            <strong>{{ $totalResults }}</strong> hasil ditemukan
            @if ($search || $technology || ($sort && $sort !== 'newest'))
                <span class="badge-filter-active">Filter aktif</span>
            @endif
        </span>
        @if ($search || $technology || ($sort && $sort !== 'newest') || $perPage != 10)
            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">Reset Filter</a>
        @endif
    </div>

    @if ($projects->isEmpty())
        <div class="card empty-state">
            <h2>0 hasil ditemukan</h2>
            @if ($search)
                <p class="card-text">
                    Tidak ada project yang sesuai dengan kata kunci "<strong>{{ $search }}</strong>".
                </p>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset Pencarian</a>
            @else
                <p class="card-text">
                    Tidak ada project yang sesuai dengan kombinasi filter yang Anda pilih.
                </p>
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Reset Filter</a>
            @endif
        </div>
    @else
        <div class="project-grid">
            @foreach ($projects as $project)
                @php
                    $runningNumber = $projects->firstItem() + $loop->index;
                @endphp
                <article class="project-item">
                    <a href="{{ route('projects.show', $project) }}" class="project-card-media-link" aria-label="Buka detail {{ $project->title }}">
                        @if ($project->thumbnail)
                            <img
                                src="{{ asset('storage/' . $project->thumbnail) }}"
                                alt="{{ $project->title }}"
                                class="project-card-thumb"
                                loading="lazy"
                            >
                        @else
                            <div class="project-thumb-editorial">
                                <div class="project-thumb-editorial-top">
                                    <span class="project-thumb-index">{{ str_pad((string) $runningNumber, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="project-thumb-category">{{ $project->category?->name ?? ($project->technology ?: 'Proyek Web') }}</span>
                                </div>
                                <div class="project-thumb-editorial-title">{{ $project->title }}</div>
                            </div>
                        @endif
                    </a>

                    <div class="project-item-body">
                        <div class="project-item-header">
                            <span class="tag tag-number">#{{ $runningNumber }}</span>
                            <div class="tag-list">
                                @if ($project->category)
                                    <span class="tag">{{ $project->category->name }}</span>
                                @endif
                                @if ($project->technology)
                                    <span class="tag tag-primary">{{ $project->technology }}</span>
                                @endif
                            </div>
                        </div>

                        <h2 class="project-item-title">
                            <a href="{{ route('projects.show', $project) }}" class="project-title-link">
                                {{ $project->title }}
                            </a>
                        </h2>

                        <p class="project-item-desc">{{ $project->description }}</p>

                        <div class="project-item-footer">
                            @if ($project->project_date)
                                <time class="project-date" datetime="{{ \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') }}">
                                    {{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}
                                </time>
                            @else
                                <span class="project-date">Tanggal belum diisi</span>
                            @endif

                            <a href="{{ route('projects.show', $project) }}" class="text-link">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            <div class="pagination-summary">
                <span>
                    Menampilkan <strong>{{ $projects->firstItem() }}</strong> &ndash; <strong>{{ $projects->lastItem() }}</strong> dari <strong>{{ $projects->total() }}</strong> project
                </span>
            </div>
            {{ $projects->links() }}
        </div>
    @endif
@endsection
