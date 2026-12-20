@extends('layouts.app')

@section('title', $project->title)

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('projects.index') }}">Projects</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $project->title }}</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">{{ $project->typeLabel() }}</p>
            <h1 class="page-title">{{ $project->title }}</h1>
            <p class="page-subtitle">
                @if ($project->project_type === 'planned')
                    Planned academic team project. Currently in the planning stage; implementation has not started.
                @elseif ($project->project_type === 'actual')
                    Academic project documentation, technology stack, and available links.
                @else
                    Practice and demo project entry kept in the catalog to demonstrate search, filtering, and REST API features.
                @endif
            </p>
        </div>

        <div class="header-actions">
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="btn btn-primary">GitHub Repo</a>
            @endif
            @if ($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="btn btn-secondary">Live Demo</a>
            @endif
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="project-detail-meta-bar">
        <span>Type: <strong>{{ $project->typeLabel() }}</strong></span>
        @if ($project->category)
            <span>Category: <strong>{{ $project->category->name }}</strong></span>
        @endif
        @if ($project->technology)
            <span>Stack: <strong>{{ $project->technology }}</strong></span>
        @endif
        @if ($project->project_date)
            <span>Date: <strong>{{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</strong></span>
        @endif
        <span>
            Status:
            <span class="badge-status {{ $project->status === 'published' ? 'badge-status-published' : 'badge-status-draft' }}">
                {{ ucfirst($project->status) }}
            </span>
        </span>
    </div>

    @if ($project->thumbnail)
        <div class="project-detail-hero">
            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->title }}"
                class="project-detail-thumb"
            >
        </div>
    @endif

    <section class="card" aria-labelledby="desc-heading">
        <h2 id="desc-heading" class="card-title">Overview</h2>
        <p class="card-text" style="white-space: pre-line; max-width: var(--reading-max);">{{ $project->description }}</p>
    </section>

    @php
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
    @endphp

    @if ($project->images->isNotEmpty() || $isAdmin)
        <section class="card" aria-labelledby="gallery-heading">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
                <h2 id="gallery-heading" class="card-title" style="margin: 0;">Project Gallery</h2>
                <span class="tag">{{ $project->images->count() }} Gambar</span>
            </div>

            @if ($isAdmin)
                <div style="margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--line);">
                    <form action="{{ route('projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" data-loading-text="Uploading...">
                        @csrf

                        <div class="form-group">
                            <label for="gallery_images" class="form-label">Upload Gallery Images</label>
                            <input
                                type="file"
                                id="gallery_images"
                                name="images[]"
                                class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                                accept="image/*"
                                multiple
                                required
                            >
                            <small class="form-hint">
                                Select one or more images (JPG, PNG, WEBP, max 4MB each, min 400x300 px).
                            </small>

                            @error('images')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            @error('images.*')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="btn-group" style="margin-top: 0.85rem;">
                            <button type="submit" class="btn btn-primary btn-sm">Upload to Gallery</button>
                        </div>
                    </form>
                </div>
            @endif

            @if ($project->images->isEmpty())
                <div class="gallery-empty-box">
                    <p style="margin: 0;">No gallery images uploaded for this project yet.</p>
                </div>
            @else
                <div class="gallery-grid">
                    @foreach ($project->images as $img)
                        <div class="gallery-card">
                            <a href="{{ asset('storage/' . $img->image) }}" target="_blank" rel="noopener">
                                <img
                                    src="{{ asset('storage/' . $img->image) }}"
                                    alt="{{ $img->caption ?: $project->title . ' screenshot ' . $loop->iteration }}"
                                    class="gallery-card-img"
                                    loading="lazy"
                                >
                            </a>
                            <div class="gallery-card-body">
                                <span class="gallery-card-num">Image #{{ $loop->iteration }}</span>
                                @if ($isAdmin)
                                    <form
                                        action="{{ route('projects.gallery.destroy', [$project, $img]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Remove this image from the gallery?');"
                                        style="margin: 0;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($isAdmin)
        <div class="btn-group">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-primary">Edit Project</a>

            <form
                action="{{ route('projects.destroy', $project) }}"
                method="POST"
                onsubmit="return confirm('Move this project to Trash?');"
                style="margin: 0;"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Project</button>
            </form>

            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Back to Admin Projects</a>
        </div>
    @endif
@endsection
