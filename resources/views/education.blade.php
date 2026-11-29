@extends('layouts.app')

@section('title', 'Education')

@section('content')

    <div class="page-header">
        <h1 class="page-title">Education</h1>
        <p class="page-subtitle">Riwayat pendidikan formal yang telah dan sedang saya tempuh.</p>
    </div>

    @forelse ($educations as $education)
        <div class="education-item">
            <div class="education-year">{{ $education->period }}</div>
            <h2 class="card-title">{{ $education->institution }}</h2>
            <div class="card-subtitle">{{ $education->program }}</div>
            <p class="card-text">{{ $education->description }}</p>
        </div>
    @empty
        <div class="card empty-state">
            <p class="card-text">Belum ada data riwayat pendidikan.</p>
        </div>
    @endforelse

@endsection
