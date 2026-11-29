@extends('layouts.app')

@section('title', 'Kelola Experiences')

@section('content')

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Kelola Experiences</h1>
            <p class="page-subtitle">Perubahan data di halaman ini otomatis menghapus cache <code>portfolio.experiences</code>.</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('post.dashboard') }}" class="btn btn-secondary">Dashboard</a>
            <a href="{{ route('about') }}" class="btn btn-secondary">Lihat Halaman About</a>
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
        <h2 class="card-title" style="margin-bottom: 1rem;">Tambah Pengalaman</h2>
        <form action="{{ route('post.experiences.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="role" class="form-label">Peran / Posisi</label>
                <input type="text" id="role" name="role" class="form-control" value="{{ old('role') }}" required>
                @error('role') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="organization" class="form-label">Organisasi / Instansi</label>
                <input type="text" id="organization" name="organization" class="form-control" value="{{ old('organization') }}" required>
                @error('organization') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="period" class="form-label">Periode</label>
                <input type="text" id="period" name="period" class="form-control" placeholder="Contoh: 2025 - Sekarang" value="{{ old('period') }}" required>
                @error('period') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengalaman</button>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Peran</th>
                        <th>Organisasi</th>
                        <th>Periode</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($experiences as $experience)
                        <tr>
                            <td>
                                <span class="admin-project-title">{{ $experience->role }}</span>
                                <span class="admin-project-desc">{{ $experience->description }}</span>
                            </td>
                            <td>{{ $experience->organization }}</td>
                            <td class="col-date">{{ $experience->period }}</td>
                            <td class="col-actions">
                                <form action="{{ route('post.experiences.destroy', $experience) }}" method="POST" onsubmit="return confirm('Hapus pengalaman ini?');" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--color-text-muted);">Belum ada data pengalaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
