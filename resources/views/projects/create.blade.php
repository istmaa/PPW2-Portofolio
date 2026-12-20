@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Projects</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">New Project</span>
    </nav>

    <div class="page-header">
        <p class="micro-label">Projects / Create</p>
        <h1 class="page-title">Tambah Project</h1>
        <p class="page-subtitle">Add a new project with classification, repository links, and optional thumbnail.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Please fix the following errors:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" data-loading-text="Saving project...">
            @csrf

            <div class="form-section">
                <h2 class="form-section-title">Basic Information</h2>
                <p class="form-section-desc">Clear title and concise summary describing what the project does.</p>

                <div class="form-group">
                    <label for="title" class="form-label">
                        Judul Project <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="e.g. SteamRent Game Rental App"
                        value="{{ old('title') }}"
                        required
                    >
                    <small class="form-hint">Minimum 5 characters.</small>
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
                        placeholder="Explain what the project solves, its core stack, and your contribution..."
                        required
                    >{{ old('description') }}</textarea>
                    <small class="form-hint">Minimum 10 characters.</small>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Classification &amp; Visibility</h2>
                <p class="form-section-desc">Control how the project is grouped in the catalog and API.</p>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="project_type" class="form-label">Project Type</label>
                        <select id="project_type" name="project_type" class="form-control @error('project_type') is-invalid @enderror">
                            <option value="actual" {{ old('project_type', 'actual') === 'actual' ? 'selected' : '' }}>Selected Work (Real Project)</option>
                            <option value="planned" {{ old('project_type') === 'planned' ? 'selected' : '' }}>In Planning</option>
                            <option value="sample" {{ old('project_type') === 'sample' ? 'selected' : '' }}>Practice / Demo</option>
                        </select>
                        @error('project_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Category <span class="optional-mark">(optional)</span>
                        </label>
                        <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Select Category</option>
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
                            Primary Stack <span class="optional-mark">(optional)</span>
                        </label>
                        <input
                            type="text"
                            id="technology"
                            name="technology"
                            class="form-control @error('technology') is-invalid @enderror"
                            placeholder="e.g. Laravel, PHP, Java, Kotlin"
                            value="{{ old('technology') }}"
                        >
                        @error('technology')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="project_date" class="form-label">
                            Project Date <span class="optional-mark">(optional)</span>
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
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft (Admin only)</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published (Public)</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <label for="is_featured" style="display: inline-flex; align-items: center; gap: 0.55rem; min-height: 44px; cursor: pointer; font-weight: 600;">
                            <input
                                id="is_featured"
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                {{ old('is_featured') ? 'checked' : '' }}
                                style="width: 1.15rem; height: 1.15rem; accent-color: var(--accent);"
                            >
                            <span>Feature on Homepage</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section-title">Links &amp; Media</h2>
                <p class="form-section-desc">Only include real repository or live demo URLs.</p>

                <div class="form-grid-2" style="margin-bottom: 1.15rem;">
                    <div class="form-group">
                        <label for="repository_url" class="form-label">
                            GitHub Repository URL <span class="optional-mark">(optional)</span>
                        </label>
                        <input
                            type="url"
                            id="repository_url"
                            name="repository_url"
                            class="form-control @error('repository_url') is-invalid @enderror"
                            placeholder="https://github.com/istmaa/..."
                            value="{{ old('repository_url') }}"
                        >
                        @error('repository_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="live_url" class="form-label">
                            Live Demo URL <span class="optional-mark">(optional)</span>
                        </label>
                        <input
                            type="url"
                            id="live_url"
                            name="live_url"
                            class="form-control @error('live_url') is-invalid @enderror"
                            placeholder="https://..."
                            value="{{ old('live_url') }}"
                        >
                        @error('live_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="thumbnail" class="form-label">Thumbnail Image</label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        class="form-control @error('thumbnail') is-invalid @enderror"
                        accept="image/*"
                    >
                    <small class="form-hint">JPG, JPEG, PNG, or WEBP. Max 2MB, min 400x300 px.</small>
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
