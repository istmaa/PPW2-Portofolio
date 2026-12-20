@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Kelola Proyek</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Tambah Project</span>
    </nav>

    <div class="page-header">
        <h1 class="page-title">Tambah Project</h1>
        <p class="page-subtitle">Tambahkan proyek baru beserta kategori, teknologi utama, dan thumbnail opsional.</p>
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
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" data-loading-text="Menyimpan project...">
            @csrf

            <div class="form-section">
                <h2 class="form-section-title">Informasi Dasar</h2>
                <p class="form-section-desc">Tuliskan judul yang spesifik dan ringkasan jelas mengenai fungsi serta tujuan proyek.</p>

                <div class="form-group">
                    <label for="title" class="form-label">
                        Judul Project <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Contoh: Sistem Inventaris Laboratorium TRPL"
                        value="{{ old('title') }}"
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
                        placeholder="Jelaskan masalah yang diselesaikan, fitur utama, dan konteks pengerjaan proyek..."
                        required
                    >{{ old('description') }}</textarea>
                    <small class="form-hint">Minimal 10 karakter.</small>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Klasifikasi & Status Publikasi</h2>
                <p class="form-section-desc">Kategori dan teknologi membantu pengunjung serta API menyaring daftar proyek.</p>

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
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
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
                            value="{{ old('technology') }}"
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
                            value="{{ old('project_date') }}"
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
                            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan dari publik)</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published (Tampil di publik)</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Gambar Thumbnail</h2>
                <p class="form-section-desc">Opsional. Jika dikosongkan, kartu proyek akan menampilkan judul tipografis secara rapi.</p>

                <div class="form-group">
                    <label for="thumbnail" class="form-label">Unggah Thumbnail</label>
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
                <button type="submit" class="btn btn-primary">Simpan Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
            </div>
        </form>
    </div>
@endsection
