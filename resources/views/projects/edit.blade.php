@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Kelola Proyek</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Edit Project</span>
    </nav>

    <div class="page-header">
        <h1 class="page-title">Edit Project</h1>
        <p class="page-subtitle">Perbarui informasi, klasifikasi, atau gambar thumbnail untuk "{{ $project->title }}".</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Periksa kembali data yang Anda masukkan:</p>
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
                <p class="form-section-desc">Perbarui judul atau ringkasan proyek.</p>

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
                    <small class="form-hint">Minimal 5 karakter.</small>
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
                    <small class="form-hint">Minimal 10 karakter.</small>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Klasifikasi & Status Publikasi</h2>
                <p class="form-section-desc">Atur kategori, teknologi, tanggal pengerjaan, serta status tayang proyek.</p>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Kategori <span class="optional-mark">(opsional)</span>
                        </label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-control @error('category_id') is-invalid @enderror"
                        >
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
                            placeholder="Contoh: Laravel, PHP, Java, Python"
                            value="{{ old('technology', $project->technology) }}"
                        >
                        @error('technology')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="project_date" class="form-label">
                            Tanggal Project <span class="optional-mark">(opsional)</span>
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
                        <select
                            id="status"
                            name="status"
                            class="form-control @error('status') is-invalid @enderror"
                            required
                        >
                            <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan dari publik)</option>
                            <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published (Tampil di publik)</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Gambar Thumbnail</h2>
                <p class="form-section-desc">Biarkan kosong jika tidak ingin mengganti thumbnail saat ini.</p>

                @if ($project->thumbnail)
                    <div class="form-group">
                        <span class="form-label">Thumbnail Saat Ini</span>
                        <img
                            src="{{ asset('storage/' . $project->thumbnail) }}"
                            alt="{{ $project->title }}"
                            style="max-width: 260px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); display: block;"
                        >
                    </div>
                @endif

                <div class="form-group">
                    <label for="thumbnail" class="form-label">{{ $project->thumbnail ? 'Ganti Thumbnail' : 'Unggah Thumbnail' }}</label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        class="form-control @error('thumbnail') is-invalid @enderror"
                        accept="image/*"
                    >
                    <small class="form-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2MB, dimensi minimal 400x300 px.</small>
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

        <div style="margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <span style="font-weight: 600; font-size: 0.94rem; color: var(--color-ink);">Galeri Proyek</span>
                <p style="margin: 0.2rem 0 0 0; font-size: 0.86rem; color: var(--color-muted);">
                    Proyek ini saat ini memiliki {{ $project->images->count() }} gambar dalam galeri.
                </p>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">
                Buka Detail & Kelola Galeri
            </a>
        </div>
    </div>
@endsection
