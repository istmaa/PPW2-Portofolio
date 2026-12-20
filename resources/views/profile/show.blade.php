@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Settings</p>
            <h1 class="page-title">Profil Saya</h1>
            <p class="page-subtitle">Informasi sesi aktif dan peran akun yang sedang digunakan.</p>
        </div>
        <div class="header-actions">
            @if ($user->role === 'admin')
                <a href="{{ route('post.dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
            @endif
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Lihat Projects</a>
        </div>
    </div>

    <div class="card" style="max-width: 680px;">
        <h2 class="card-title">Detail Akun</h2>
        <p class="card-text" style="margin-bottom: 1rem;">
            Data pengguna terautentikasi yang tercatat di database aplikasi.
        </p>
        <ul class="info-list">
            <li class="info-item">
                <span class="info-label">Nama</span>
                <span class="info-value">{{ $user->name }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $user->email }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Peran</span>
                <span class="info-value">
                    <span class="tag {{ $user->role === 'admin' ? 'tag-primary' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </span>
            </li>
            <li class="info-item">
                <span class="info-label">Terdaftar Sejak</span>
                <span class="info-value">{{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}</span>
            </li>
        </ul>
    </div>
@endsection
