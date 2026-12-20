@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Projects</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Tambah Project</span>
    </nav>

    <div class="page-header">
        <p class="micro-label">Projects / Baru</p>
        <h1 class="page-title">Tambah Project</h1>
        <p class="page-subtitle">Tambahkan proyek baru beserta kategori, klasifikasi, tautan repositori, dan gambar sampul.</p>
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
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" data-loading-text="Menyimpan proyek...">
            @csrf

            @include('projects.partials.form-fields', ['categories' => $categories])

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
            </div>
        </form>
    </div>
@endsection
