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
                    Rencana proyek tim akademik. Saat ini masih berada di tahap perencanaan dan belum masuk ke tahap implementasi.
                @elseif ($project->project_type === 'actual')
                    Ringkasan proyek kuliah dan tim, stack teknologi yang digunakan, serta tautan repositori yang tersedia.
                @else
                    Entri katalog Practice &amp; Demo untuk menguji fitur pencarian, filter, sorting, pagination, dan REST API pada aplikasi ini.
                @endif
            </p>
        </div>

        <div class="header-actions">
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="btn btn-primary">GitHub Repository</a>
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
        <span>Tipe: <strong>{{ $project->typeLabel() }}</strong></span>
        @if ($project->category)
            <span>Kategori: <strong>{{ $project->category->name }}</strong></span>
        @endif
        @if ($project->technology)
            <span>Stack: <strong>{{ $project->technology }}</strong></span>
        @endif
        @if ($project->project_date)
            <span>Tanggal: <strong>{{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</strong></span>
        @endif
        <span>
            Status:
            <span class="badge-status {{ $project->status === 'published' ? 'badge-status-published' : 'badge-status-draft' }}">
                {{ ucfirst($project->status) }}
            </span>
        </span>
    </div>

    @if ($project->thumbnailUrl())
        <figure class="project-detail-hero">
            <img
                src="{{ $project->thumbnailUrl() }}"
                alt="{{ $project->coverAltText() }}"
                width="1200"
                height="675"
                class="project-detail-thumb"
                decoding="async"
            >
            <figcaption class="cover-caption">
                @if ($project->isResponsiveConceptCover())
                    Tangkapan layar asli versi responsif mobile website TP Laboratory Research Group sebagai gambaran konsep adaptasi (bukan aplikasi Android native jadi; status In Planning).
                @elseif ($project->isContextualPhotoCover())
                    Foto kontekstual berlisensi terbuka sebagai ilustrasi tema entri Practice &amp; Demo (bukan tangkapan layar aplikasi).
                @else
                    Tangkapan layar antarmuka asli proyek.
                @endif
            </figcaption>
        </figure>
    @endif

    <section class="card" aria-labelledby="desc-heading">
        <h2 id="desc-heading" class="card-title">Ringkasan Proyek</h2>
        <p class="card-text" style="white-space: pre-line; max-width: var(--reading-max);">{{ $project->description }}</p>
    </section>

    @php
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
    @endphp

    @if ($project->images->isNotEmpty() || $isAdmin)
        <section class="card" aria-labelledby="gallery-heading">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
                <h2 id="gallery-heading" class="card-title" style="margin: 0;">Galeri Proyek</h2>
                <span class="tag">{{ $project->images->count() }} Gambar</span>
            </div>

            @if ($isAdmin)
                <div style="margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--line);">
                    <form action="{{ route('projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" data-loading-text="Mengunggah gambar...">
                        @csrf

                        <div class="form-group">
                            <label for="gallery_images" class="form-label">Unggah Gambar Galeri</label>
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
                                Pilih satu atau beberapa gambar (JPG, PNG, WEBP, maksimal 4MB per file, minimal 400x300 px).
                            </small>

                            @error('images')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            @error('images.*')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="btn-group" style="margin-top: 0.85rem;">
                            <button type="submit" class="btn btn-primary btn-sm">Unggah ke Galeri</button>
                        </div>
                    </form>
                </div>
            @endif

            @if ($project->images->isEmpty())
                <div class="gallery-empty-box">
                    <p style="margin: 0;">Belum ada gambar tambahan pada galeri proyek ini.</p>
                </div>
            @else
                <div class="gallery-grid">
                    @foreach ($project->images as $img)
                        <div class="gallery-card">
                            <a href="{{ asset('storage/' . $img->image) }}" target="_blank" rel="noopener">
                                <img
                                    src="{{ asset('storage/' . $img->image) }}"
                                    alt="{{ $img->caption ?: 'Tangkapan layar ' . $project->title . ' #' . $loop->iteration }}"
                                    class="gallery-card-img"
                                    loading="lazy"
                                >
                            </a>
                            <div class="gallery-card-body">
                                <span class="gallery-card-num">Gambar #{{ $loop->iteration }}</span>
                                @if ($isAdmin)
                                    <form
                                        action="{{ route('projects.gallery.destroy', [$project, $img]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus gambar ini dari galeri?');"
                                        style="margin: 0;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
                onsubmit="return confirm('Pindahkan proyek ini ke Trash?');"
                style="margin: 0;"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Project</button>
            </form>

            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Kembali ke Admin Projects</a>
        </div>
    @endif
@endsection
