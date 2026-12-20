@extends('layouts.app')

@section('title', 'Trash')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('post.projects') }}">Projects</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Trash</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Soft Deletes</p>
            <h1 class="page-title">Trash</h1>
            <p class="page-subtitle">Soft-deleted projects can be restored or permanently removed along with their uploaded files.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Back to Projects</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($projects->isEmpty())
        <div class="card empty-state">
            <h2>Trash is empty</h2>
            <p class="card-text">No soft-deleted projects at the moment.</p>
            <a href="{{ route('post.projects') }}" class="btn btn-secondary">Back to Projects</a>
        </div>
    @else
        <div class="admin-table-card">
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th class="col-status">Status</th>
                            <th class="col-date">Deleted At</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>
                                    <div class="admin-project-info">
                                        <span class="admin-project-title">{{ $project->title }}</span>
                                        <p class="admin-project-desc">{{ \Illuminate\Support\Str::limit($project->description, 85) }}</p>
                                    </div>
                                </td>
                                <td class="col-status">
                                    <span class="badge-status {{ $project->status === 'published' ? 'badge-status-published' : 'badge-status-draft' }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td class="col-date">
                                    <span class="project-date">{{ $project->deleted_at?->format('d M Y, H:i') ?? '-' }}</span>
                                </td>
                                <td class="col-actions">
                                    <div class="admin-actions-cell">
                                        <form action="{{ route('projects.restore', $project) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm">Restore</button>
                                        </form>

                                        <form
                                            action="{{ route('projects.forceDelete', $project) }}"
                                            method="POST"
                                            onsubmit="return confirm('Permanently delete this project and its uploaded files? This cannot be undone.');"
                                            style="margin: 0;"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete Permanently</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
