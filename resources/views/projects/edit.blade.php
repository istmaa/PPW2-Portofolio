@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Projects</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Edit Project</span>
    </nav>

    <div class="page-header">
        <p class="micro-label">Projects / Edit</p>
        <h1 class="page-title">Edit Project</h1>
        <p class="page-subtitle">Perbarui detail, klasifikasi, tautan, atau gambar sampul untuk "{{ $project->title }}".</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Periksa kembali beberapa kolom berikut:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data" data-loading-text="Menyimpan perubahan...">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h2 class="form-section-title">Informasi Dasar</h2>

                <div class="form-group">
                    <label for="title" class="form-label">
                        Judul Project <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $project->title) }}"
                        required
                    >
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">
                        Deskripsi Project <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="5"
                        required
                    >{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Klasifikasi &amp; Visibilitas</h2>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="project_type" class="form-label">Tipe Proyek</label>
                        <select id="project_type" name="project_type" class="form-control @error('project_type') is-invalid @enderror">
                            <option value="actual" {{ old('project_type', $project->project_type) === 'actual' ? 'selected' : '' }}>Selected Work (Proyek Nyata)</option>
                            <option value="planned" {{ old('project_type', $project->project_type) === 'planned' ? 'selected' : '' }}>In Planning (Tahap Perencanaan)</option>
                            <option value="sample" {{ old('project_type', $project->project_type) === 'sample' ? 'selected' : '' }}>Practice &amp; Demo</option>
                        </select>
                        @error('project_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Kategori <span class="optional-mark">(opsional)</span>
                        </label>
                        <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $project->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="technology" class="form-label">
                            Teknologi Utama <span class="optional-mark">(opsional)</span>
                        </label>
                        <input
                            type="text"
                            id="technology"
                            name="technology"
                            class="form-control @error('technology') is-invalid @enderror"
                            value="{{ old('technology', $project->technology) }}"
                        >
                        @error('technology')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="project_date" class="form-label">
                            Tanggal Proyek <span class="optional-mark">(opsional)</span>
                        </label>
                        <input
                            type="date"
                            id="project_date"
                            name="project_date"
                            class="form-control @error('project_date') is-invalid @enderror"
                            value="{{ old('project_date', $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : '') }}"
                        >
                        @error('project_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">
                            Status <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft (Hanya admin)</option>
                            <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published (Tampil publik)</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <input type="hidden" name="is_featured" value="0">
                        <label for="is_featured" style="display: inline-flex; align-items: center; gap: 0.55rem; min-height: 44px; cursor: pointer; font-weight: 600;">
                            <input
                                id="is_featured"
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                                style="width: 1.15rem; height: 1.15rem; accent-color: var(--accent);"
                            >
                            <span>Tampilkan di Selected Projects (Home)</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Tautan &amp; Media</h2>

                <div class="form-grid-2" style="margin-bottom: 1.15rem;">
                    <div class="form-group">
                        <label for="repository_url" class="form-label">
                            URL GitHub Repository <span class="optional-mark">(opsional)</span>
                        </label>
                        <input
                            type="url"
                            id="repository_url"
                            name="repository_url"
                            class="form-control @error('repository_url') is-invalid @enderror"
                            placeholder="https://github.com/istmaa/..."
                            value="{{ old('repository_url', $project->repository_url) }}"
                        >
                        @error('repository_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="live_url" class="form-label">
                            URL Live Demo <span class="optional-mark">(opsional)</span>
                        </label>
                        <input
                            type="url"
                            id="live_url"
                            name="live_url"
                            class="form-control @error('live_url') is-invalid @enderror"
                            placeholder="https://..."
                            value="{{ old('live_url', $project->live_url) }}"
                        >
                        @error('live_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                @if ($project->thumbnailUrl())
                    <div class="form-group">
                        <span class="form-label">Gambar Sampul Saat Ini</span>
                        <img
                            src="{{ $project->thumbnailUrl() }}"
                            alt="{{ $project->coverAltText() }}"
                            style="max-width: 280px; aspect-ratio: 16 / 9; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--line); display: block;"
                        >
                    </div>
                @endif

                <div class="form-group">
                    <label for="thumbnail" class="form-label">{{ $project->thumbnail ? 'Ganti Gambar Sampul' : 'Unggah Gambar Sampul' }}</label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        class="form-control @error('thumbnail') is-invalid @enderror"
                        accept="image/*"
                    >
                    <small class="form-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2MB, minimal 400x300 px.</small>
                    @error('thumbnail')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <div style="margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <span style="font-weight: 600; font-size: 0.94rem; color: var(--ink);">Galeri Proyek</span>
                <p style="margin: 0.2rem 0 0 0; font-size: 0.86rem; color: var(--muted);">
                    Proyek ini saat ini memiliki {{ $project->images->count() }} gambar galeri.
                </p>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">
                Buka Detail &amp; Galeri
            </a>
        </div>
    </div>
@endsection
