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

            @include('projects.partials.form-fields', ['project' => $project, 'categories' => $categories])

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
