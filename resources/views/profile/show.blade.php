@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Account Settings</p>
            <h1 class="page-title">Profil Saya</h1>
            <p class="page-subtitle">Active session and role information for your account.</p>
        </div>
        <div class="header-actions">
            @if ($user->role === 'admin')
                <a href="{{ route('post.dashboard') }}" class="btn btn-primary">Open Dashboard</a>
            @endif
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Browse Projects</a>
        </div>
    </div>

    <div class="card" style="max-width: 680px;">
        <h2 class="card-title">Account Details</h2>
        <p class="card-text" style="margin-bottom: 1rem;">
            Authenticated user details recorded in the database.
        </p>
        <ul class="info-list">
            <li class="info-item">
                <span class="info-label">Name</span>
                <span class="info-value">{{ $user->name }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $user->email }}</span>
            </li>
            <li class="info-item">
                <span class="info-label">Role</span>
                <span class="info-value">
                    <span class="tag {{ $user->role === 'admin' ? 'tag-primary' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </span>
            </li>
            <li class="info-item">
                <span class="info-label">Member Since</span>
                <span class="info-value">{{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}</span>
            </li>
        </ul>
    </div>
@endsection
