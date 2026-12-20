@extends('layouts.app')

@section('title', 'Education')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Education</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <p class="micro-label">Academic History</p>
            <h1 class="page-title">Education</h1>
            <p class="page-subtitle">Changes here automatically invalidate the <code>portfolio.educations</code> cache.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('education') }}" class="btn btn-secondary">View Education Page</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <p class="alert-title">Please fix the following errors:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="form-card" style="margin-bottom: 1.75rem;">
        <h2 class="card-title" style="margin-bottom: 1rem;">Add Education</h2>
        <form action="{{ route('post.educations.store') }}" method="POST" data-loading-text="Saving...">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="institution" class="form-label">
                        Institution <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="institution"
                        name="institution"
                        class="form-control @error('institution') is-invalid @enderror"
                        placeholder="e.g. Universitas Gadjah Mada"
                        value="{{ old('institution') }}"
                        required
                    >
                    @error('institution') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="program" class="form-label">
                        Program / Major <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="program"
                        name="program"
                        class="form-control @error('program') is-invalid @enderror"
                        placeholder="e.g. Applied Bachelor's Degree in Software Engineering Technology"
                        value="{{ old('program') }}"
                        required
                    >
                    @error('program') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="period" class="form-label">
                        Period <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="period"
                        name="period"
                        class="form-control @error('period') is-invalid @enderror"
                        placeholder="e.g. 2025 - Present"
                        value="{{ old('period') }}"
                        required
                    >
                    @error('period') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="sort_order" class="form-label">
                        Sort Order <span class="optional-mark">(optional)</span>
                    </label>
                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        min="0"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        value="{{ old('sort_order', 0) }}"
                    >
                    @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group" style="margin-top: 1.15rem;">
                <label for="description" class="form-label">
                    Description <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Relevant coursework or focus area (minimum 10 characters)..."
                    required
                >{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Save Education</button>
            </div>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header">
            <div>
                <h2 class="card-title" style="margin-bottom: 0.1rem;">Education Records</h2>
                <p class="card-text" style="font-size: 0.85rem;">Click Edit on any row to update inline and clear cache.</p>
            </div>
            <span class="tag">{{ $educations->count() }} entries</span>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Program</th>
                        <th class="col-date">Period</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($educations as $education)
                        <tr>
                            <td>
                                <span class="admin-project-title">{{ $education->institution }}</span>
                                <p class="admin-project-desc">{{ \Illuminate\Support\Str::limit($education->description, 95) }}</p>
                            </td>
                            <td>{{ $education->program }}</td>
                            <td class="col-date">{{ str_replace('—', '-', $education->period) }}</td>
                            <td class="col-actions">
                                <div class="admin-actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        data-edit-toggle="edit-education-{{ $education->id }}"
                                        aria-expanded="false"
                                        aria-controls="edit-education-{{ $education->id }}"
                                    >
                                        Edit
                                    </button>
                                    <form
                                        action="{{ route('post.educations.destroy', $education) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this education entry?');"
                                        style="margin: 0; display: inline;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-education-{{ $education->id }}" class="inline-edit-row" hidden>
                            <td colspan="4">
                                <form action="{{ route('post.educations.update', $education) }}" method="POST" data-loading-text="Saving...">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="edu_inst_{{ $education->id }}" class="form-label">Institution</label>
                                            <input type="text" id="edu_inst_{{ $education->id }}" name="institution" class="form-control" value="{{ $education->institution }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_prog_{{ $education->id }}" class="form-label">Program / Major</label>
                                            <input type="text" id="edu_prog_{{ $education->id }}" name="program" class="form-control" value="{{ $education->program }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_period_{{ $education->id }}" class="form-label">Period</label>
                                            <input type="text" id="edu_period_{{ $education->id }}" name="period" class="form-control" value="{{ str_replace('—', '-', $education->period) }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_sort_{{ $education->id }}" class="form-label">Sort Order</label>
                                            <input type="number" id="edu_sort_{{ $education->id }}" name="sort_order" min="0" class="form-control" value="{{ $education->sort_order }}">
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-top: 1rem;">
                                        <label for="edu_desc_{{ $education->id }}" class="form-label">Description</label>
                                        <textarea id="edu_desc_{{ $education->id }}" name="description" rows="3" class="form-control" required>{{ $education->description }}</textarea>
                                    </div>

                                    <div class="btn-group" style="margin-top: 1rem;">
                                        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                                        <button type="button" class="btn btn-secondary btn-sm" data-edit-toggle="edit-education-{{ $education->id }}">Cancel</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No education entries recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
