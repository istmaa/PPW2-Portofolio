@extends('layouts.app')

@section('title', 'Kelola Pendidikan')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Kelola Pendidikan</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Kelola Pendidikan</h1>
            <p class="page-subtitle">Perubahan data di halaman ini otomatis menghapus cache <code>portfolio.educations</code>.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('education') }}" class="btn btn-secondary">Lihat Halaman Pendidikan</a>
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
                <p class="alert-title">Periksa kembali data pendidikan:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="form-card" style="margin-bottom: 1.75rem;">
        <h2 class="card-title" style="margin-bottom: 1rem;">Tambah Riwayat Pendidikan</h2>
        <form action="{{ route('post.educations.store') }}" method="POST" data-loading-text="Menyimpan...">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="institution" class="form-label">
                        Institusi <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="institution"
                        name="institution"
                        class="form-control @error('institution') is-invalid @enderror"
                        placeholder="Contoh: Universitas Gadjah Mada"
                        value="{{ old('institution') }}"
                        required
                    >
                    @error('institution') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="program" class="form-label">
                        Program / Jurusan <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="program"
                        name="program"
                        class="form-control @error('program') is-invalid @enderror"
                        placeholder="Contoh: D4 Teknologi Rekayasa Perangkat Lunak"
                        value="{{ old('program') }}"
                        required
                    >
                    @error('program') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="period" class="form-label">
                        Periode <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="period"
                        name="period"
                        class="form-control @error('period') is-invalid @enderror"
                        placeholder="Contoh: 2024 - Sekarang"
                        value="{{ old('period') }}"
                        required
                    >
                    @error('period') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="sort_order" class="form-label">
                        Urutan Tampil <span class="optional-mark">(opsional)</span>
                    </label>
                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        min="0"
                        class="form-control @error('sort_order') is-invalid @enderror"
                        placeholder="0"
                        value="{{ old('sort_order', 0) }}"
                    >
                    @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group" style="margin-top: 1.15rem;">
                <label for="description" class="form-label">
                    Deskripsi <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Jelaskan fokus studi atau peminatan (minimal 10 karakter)..."
                    required
                >{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Pendidikan</button>
            </div>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header">
            <div>
                <h2 class="card-title" style="margin-bottom: 0.1rem;">Daftar Riwayat Pendidikan</h2>
                <p class="card-text" style="font-size: 0.85rem;">Klik Edit untuk memperbarui data dan mengosongkan cache otomatis.</p>
            </div>
            <span class="tag">{{ $educations->count() }} data</span>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Institusi</th>
                        <th>Program</th>
                        <th class="col-date">Periode</th>
                        <th class="col-actions">Aksi</th>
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
                                        onsubmit="return confirm('Hapus riwayat pendidikan ini?');"
                                        style="margin: 0; display: inline;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-education-{{ $education->id }}" class="inline-edit-row" hidden>
                            <td colspan="4">
                                <form action="{{ route('post.educations.update', $education) }}" method="POST" data-loading-text="Menyimpan...">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="edu_inst_{{ $education->id }}" class="form-label">Institusi</label>
                                            <input type="text" id="edu_inst_{{ $education->id }}" name="institution" class="form-control" value="{{ $education->institution }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_prog_{{ $education->id }}" class="form-label">Program / Jurusan</label>
                                            <input type="text" id="edu_prog_{{ $education->id }}" name="program" class="form-control" value="{{ $education->program }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_period_{{ $education->id }}" class="form-label">Periode</label>
                                            <input type="text" id="edu_period_{{ $education->id }}" name="period" class="form-control" value="{{ str_replace('—', '-', $education->period) }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edu_sort_{{ $education->id }}" class="form-label">Urutan Tampil</label>
                                            <input type="number" id="edu_sort_{{ $education->id }}" name="sort_order" min="0" class="form-control" value="{{ $education->sort_order }}">
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-top: 1rem;">
                                        <label for="edu_desc_{{ $education->id }}" class="form-label">Deskripsi</label>
                                        <textarea id="edu_desc_{{ $education->id }}" name="description" rows="3" class="form-control" required>{{ $education->description }}</textarea>
                                    </div>

                                    <div class="btn-group" style="margin-top: 1rem;">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                        <button type="button" class="btn btn-secondary btn-sm" data-edit-toggle="edit-education-{{ $education->id }}">Batal</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada data riwayat pendidikan. Tambahkan data pertama melalui formulir di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
