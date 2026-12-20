@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Selected Work &amp; Practice</p>
            <h1 class="page-title">Projects</h1>
            <p class="page-subtitle">
                Proyek kuliah dan kerja tim ditampilkan lebih dulu, diikuti katalog Practice &amp; Demo yang digunakan untuk menguji pencarian, filter, sorting, pagination, dan REST API.
            </p>
        </div>

        @auth
            @if (Auth::user()->role === 'admin')
                <div class="header-actions">
                    <a href="{{ route('post.projects') }}" class="btn btn-secondary">Manage Projects</a>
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

    <nav class="type-tabs" aria-label="Filter tipe proyek">
        <a href="{{ route('projects.index', array_filter(['search' => $search, 'technology' => $technology, 'category' => $category, 'sort' => $sort, 'per_page' => $perPage != 10 ? $perPage : null])) }}"
           class="type-tab {{ empty($type) ? 'active' : '' }}">
            All Projects
        </a>
        <a href="{{ route('projects.index', array_filter(['type' => 'actual', 'search' => $search, 'technology' => $technology, 'category' => $category, 'sort' => $sort, 'per_page' => $perPage != 10 ? $perPage : null])) }}"
           class="type-tab {{ $type === 'actual' ? 'active' : '' }}">
            Selected Work
        </a>
        <a href="{{ route('projects.index', array_filter(['type' => 'sample', 'search' => $search, 'technology' => $technology, 'category' => $category, 'sort' => $sort, 'per_page' => $perPage != 10 ? $perPage : null])) }}"
           class="type-tab {{ $type === 'sample' ? 'active' : '' }}">
            Practice &amp; Demo
        </a>
    </nav>

    <div class="projects-toolbar">
        <form action="{{ route('projects.index') }}" method="GET" class="projects-filter-form">
            @if ($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endif

            <div class="filter-group filter-group-search">
                <label for="search" class="filter-label">Search</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari judul atau deskripsi proyek..."
                    class="form-control"
                >
            </div>

            @if ($categories->isNotEmpty())
                <div class="filter-group filter-group-select">
                    <label for="category" class="filter-label">Category</label>
                    <select name="category" id="category" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $category === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="filter-group filter-group-select">
                <label for="technology" class="filter-label">Technology</label>
                <select name="technology" id="technology" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Stack</option>
                    @foreach ($technologies as $tech)
                        <option value="{{ $tech }}" {{ $technology === $tech ? 'selected' : '' }}>
                            {{ $tech }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group filter-group-select">
                <label for="sort" class="filter-label">Sort</label>
                <select name="sort" id="sort" class="form-control" onchange="this.form.submit()">
                    <option value="" {{ empty($sort) ? 'selected' : '' }}>Urutan Utama</option>
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Tanggal Terbaru</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Tanggal Terlama</option>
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
                @if ($search || $technology || $category || $type || $sort || $perPage != 10)
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="results-info-bar">
        <span>
            <strong>{{ $totalResults }}</strong> hasil ditemukan
            @if ($search || $technology || $category || $type || $sort)
                <span class="badge-filter-active">Filter aktif</span>
            @endif
        </span>
        @if ($search || $technology || $category || $type || $sort || $perPage != 10)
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
                    Belum ada proyek yang cocok dengan kombinasi filter yang dipilih.
                </p>
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Reset Filter</a>
            @endif
        </div>
    @else
        <div class="project-grid">
            @foreach ($projects as $project)
                @php
                    $runningNumber = $projects->firstItem() + $loop->index;
                    $isReal = in_array($project->project_type, ['actual', 'planned'], true);
                    $thumbUrl = $project->thumbnailUrl();
                @endphp
                <article class="project-item {{ $isReal ? 'project-item-actual' : '' }}" data-reveal>
                    <a href="{{ route('projects.show', $project) }}" class="project-card-media-link" aria-label="Buka detail {{ $project->title }}">
                        @if ($thumbUrl)
                            <img
                                src="{{ $thumbUrl }}"
                                alt="{{ $project->coverAltText() }}"
                                class="project-card-thumb"
                                loading="lazy"
                            >
                        @else
                            <div class="project-plate {{ $isReal ? 'project-plate-dark' : $project->plateThemeClass() }}">
                                <div class="project-plate-top">
                                    <span class="project-plate-index">{{ str_pad((string) $runningNumber, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="project-plate-cat">{{ $project->category?->name ?? 'Practice & Demo' }}</span>
                                </div>
                                <div class="project-plate-title">{{ $project->title }}</div>
                                <div class="project-plate-foot">
                                    <span class="project-plate-stack">{{ $project->technology ?: 'Demo' }}</span>
                                    <span class="project-plate-cat">{{ $project->typeLabel() }}</span>
                                </div>
                            </div>
                        @endif
                    </a>

                    <div class="project-item-body">
                        <div class="project-item-header">
                            <span class="tag">#{{ $runningNumber }}</span>
                            <div class="tag-list">
                                @if ($project->project_type === 'planned')
                                    <span class="badge-status badge-status-draft">In Planning</span>
                                @elseif ($project->project_type === 'actual')
                                    <span class="tag tag-dark">Selected Work</span>
                                @else
                                    <span class="tag">Practice &amp; Demo</span>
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
                                <span class="project-date">-</span>
                            @endif

                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                @if ($project->repository_url)
                                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="text-link">GitHub</a>
                                @endif
                                @if ($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="text-link">Live Demo</a>
                                @endif
                                <a href="{{ route('projects.show', $project) }}" class="text-link">View Project</a>
                            </div>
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
