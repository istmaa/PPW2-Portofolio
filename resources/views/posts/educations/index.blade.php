@extends('layouts.app')

@section('title', 'Kelola Educations')

@section('content')

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Kelola Educations</h1>
            <p class="page-subtitle">Perubahan data di halaman ini otomatis menghapus cache <code>portfolio.educations</code>.</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('post.dashboard') }}" class="btn btn-secondary">Dashboard</a>
            <a href="{{ route('education') }}" class="btn btn-secondary">Lihat Halaman Education</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="form-card" style="margin-bottom: 1.5rem;">
        <h2 class="card-title" style="margin-bottom: 1rem;">Tambah Riwayat Pendidikan</h2>
        <form action="{{ route('post.educations.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="institution" class="form-label">Institusi</label>
                <input type="text" id="institution" name="institution" class="form-control" value="{{ old('institution') }}" required>
                @error('institution') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="program" class="form-label">Program / Jurusan</label>
                <input type="text" id="program" name="program" class="form-control" value="{{ old('program') }}" required>
                @error('program') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="period" class="form-label">Periode</label>
                <input type="text" id="period" name="period" class="form-control" placeholder="Contoh: 2024 - Sekarang" value="{{ old('period') }}" required>
                @error('period') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pendidikan</button>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Institusi</th>
                        <th>Program</th>
                        <th>Periode</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($educations as $education)
                        <tr>
                            <td>
                                <span class="admin-project-title">{{ $education->institution }}</span>
                                <span class="admin-project-desc">{{ $education->description }}</span>
                            </td>
                            <td>{{ $education->program }}</td>
                            <td class="col-date">{{ $education->period }}</td>
                            <td class="col-actions">
                                <form action="{{ route('post.educations.destroy', $education) }}" method="POST" onsubmit="return confirm('Hapus riwayat pendidikan ini?');" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--color-text-muted);">Belum ada data riwayat pendidikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
