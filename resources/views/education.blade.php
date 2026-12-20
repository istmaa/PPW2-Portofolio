@extends('layouts.app')

@section('title', 'Pendidikan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Riwayat Pendidikan</h1>
        <p class="page-subtitle">Jalur pendidikan formal yang telah dan sedang saya tempuh.</p>
    </div>

    @if ($educations->isEmpty())
        <div class="card empty-state">
            <h2>Belum ada data riwayat pendidikan</h2>
            <p class="card-text">Data pendidikan formal akan tampil di halaman ini setelah ditambahkan melalui panel admin.</p>
        </div>
    @else
        <div class="card">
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
