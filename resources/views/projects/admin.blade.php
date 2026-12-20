@extends('layouts.app')

@section('title', 'Pengelolaan Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Kelola Proyek</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Pengelolaan Project</h1>
            <p class="page-subtitle">Kelola katalog proyek, status publikasi, kategori, dan galeri gambar.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('projects.trash') }}" class="btn btn-secondary">Trash</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="projects-toolbar">
        <form action="{{ route('post.projects') }}" method="GET" class="projects-filter-form">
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
                <label for="status" class="filter-label">Status</label>
                <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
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
                @if ($search || $status || $technology || $perPage != 10)
                    <a href="{{ route('post.projects') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="results-info-bar">
        <span>
            <strong>{{ $totalResults }}</strong> hasil ditemukan
            @if ($search || $status || $technology)
                <span class="badge-filter-active">Filter aktif</span>
            @endif
        </span>
        @if ($search || $status || $technology || $perPage != 10)
            <a href="{{ route('post.projects') }}" class="btn btn-secondary btn-sm">Reset Filter</a>
        @endif
    </div>

    @if ($projects->isEmpty())
        <div class="card empty-state">
            <h2>0 hasil ditemukan</h2>
            <p class="card-text">
                Tidak ada proyek yang sesuai dengan kata kunci atau filter yang dipilih.
            </p>
            <div class="btn-group" style="justify-content: center;">
                <a href="{{ route('post.projects') }}" class="btn btn-secondary">Reset Filter</a>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project</a>
            </div>
        </div>
    @else
        <div class="admin-table-card">
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="col-num">#</th>
                            <th class="col-project">Nama Proyek</th>
                            <th class="col-tech">Kategori & Teknologi</th>
                            <th class="col-date">Tanggal</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            @php
                                $rowNum = $projects->firstItem() + $loop->index;
                            @endphp
                            <tr>
                                <td class="col-num">
                                    <span class="admin-row-num">{{ $rowNum }}</span>
                                </td>
                                <td class="col-project">
                                    <div class="admin-project-cell">
                                        @if ($project->thumbnail)
                                            <a href="{{ route('projects.show', $project) }}" style="display: block; flex-shrink: 0;">
                                                <img
                                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                                    alt="{{ $project->title }}"
                                                    class="admin-thumb-mini"
                                                >
                                            </a>
                                        @else
                                            <div class="admin-thumb-mini admin-thumb-mini-empty" aria-hidden="true">
                                                {{ str_pad((string) $rowNum, 2, '0', STR_PAD_LEFT) }}
                                            </div>
                                        @endif
                                        <div class="admin-project-info">
                                            <a href="{{ route('projects.show', $project) }}" class="admin-project-title">
                                                {{ $project->title }}
                                            </a>
                                            <p class="admin-project-desc">
                                                {{ \Illuminate\Support\Str::limit($project->description, 65) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-tech">
                                    <div class="tag-list">
                                        @if ($project->category)
                                            <span class="tag">{{ $project->category->name }}</span>
                                        @endif
                                        @if ($project->technology)
                                            <span class="tag tag-primary">{{ $project->technology }}</span>
                                        @endif
                                        @if (! $project->category && ! $project->technology)
                                            <span class="text-muted-dash">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="col-date">
                                    @if ($project->project_date)
                                        <span class="project-date">{{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</span>
                                    @else
                                        <span class="text-muted-dash">-</span>
                                    @endif
                                </td>
                                <td class="col-status">
                                    @if ($project->status === 'published')
                                        <span class="badge-status badge-status-published">Published</span>
                                    @else
                                        <span class="badge-status badge-status-draft">Draft</span>
                                    @endif
                                </td>
                                <td class="col-actions">
                                    <div class="admin-actions-cell">
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">Lihat</a>
                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form
                                            action="{{ route('projects.destroy', $project) }}"
                                            method="POST"
                                            onsubmit="return confirm('Pindahkan proyek ini ke Trash?');"
                                            style="margin: 0; display: inline;"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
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
                    Menampilkan <strong>{{ $projects->firstItem() }}</strong> &ndash; <strong>{{ $projects->lastItem() }}</strong> dari <strong>{{ $projects->total() }}</strong> project
                </span>
            </div>
            {{ $projects->links() }}
        </div>
    @endif
@endsection
