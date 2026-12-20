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
            <p class="micro-label">Academic History</p>
            <h1 class="page-title">Education</h1>
            <p class="page-subtitle">Formal education and relevant software engineering coursework.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('about') }}" class="btn btn-secondary">Back to About</a>
        </div>
    </div>

    @if ($educations->isEmpty())
        <div class="card empty-state">
            <h2>No education records yet</h2>
            <p class="card-text">Education records added in the admin panel will appear here.</p>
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
