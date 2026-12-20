@extends('layouts.app')

@section('title', 'Education')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('about') }}">About</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Education</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Education</p>
            <h1 class="page-title">Education</h1>
            <p class="page-subtitle">Riwayat pendidikan formal dan mata kuliah inti rekayasa perangkat lunak yang sedang ditempuh.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('about') }}" class="btn btn-secondary">Kembali ke About</a>
        </div>
    </div>

    @if ($educations->isEmpty())
        <div class="card empty-state">
            <h2>Belum ada data Education</h2>
            <p class="card-text">Riwayat pendidikan yang ditambahkan melalui panel admin akan ditampilkan di halaman ini.</p>
        </div>
    @else
        <div class="card" data-reveal>
            <ol class="timeline">
                @foreach ($educations as $education)
                    <li class="timeline-item">
                        <div class="timeline-period">{{ str_replace('—', '-', $education->period) }}</div>
                        <div class="timeline-body">
                            <h2>{{ $education->institution }}</h2>
                            <div class="timeline-org">{{ $education->program }}</div>
                            <p class="timeline-desc">{{ $education->description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif
@endsection
