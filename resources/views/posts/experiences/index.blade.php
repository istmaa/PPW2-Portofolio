@extends('layouts.app')

@section('title', 'Kelola Pengalaman')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('post.dashboard') }}">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Kelola Pengalaman</span>
    </nav>

    <div class="page-header page-header-action">
        <div>
            <h1 class="page-title">Kelola Pengalaman</h1>
            <p class="page-subtitle">Perubahan data di halaman ini otomatis menghapus cache <code>portfolio.experiences</code>.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('about') }}" class="btn btn-secondary">Lihat Halaman Tentang</a>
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
                <p class="alert-title">Periksa kembali data pengalaman:</p>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="form-card" style="margin-bottom: 1.75rem;">
        <h2 class="card-title" style="margin-bottom: 1rem;">Tambah Pengalaman</h2>
        <form action="{{ route('post.experiences.store') }}" method="POST" data-loading-text="Menyimpan...">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="role" class="form-label">
                        Peran / Posisi <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="role"
                        name="role"
                        class="form-control @error('role') is-invalid @enderror"
                        placeholder="Contoh: Peserta Praktikum Pemrograman Web 2"
                        value="{{ old('role') }}"
                        required
                    >
                    @error('role') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="organization" class="form-label">
                        Organisasi / Instansi <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="organization"
                        name="organization"
                        class="form-control @error('organization') is-invalid @enderror"
                        placeholder="Contoh: Sekolah Vokasi UGM"
                        value="{{ old('organization') }}"
                        required
                    >
                    @error('organization') <small class="text-danger">{{ $message }}</small> @enderror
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
                        placeholder="Contoh: 2025 - Sekarang"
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
                    placeholder="Jelaskan kegiatan atau tanggung jawab yang dikerjakan (minimal 10 karakter)..."
                    required
                >{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Pengalaman</button>
            </div>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header">
            <div>
                <h2 class="card-title" style="margin-bottom: 0.1rem;">Daftar Pengalaman</h2>
                <p class="card-text" style="font-size: 0.85rem;">Klik Edit pada baris mana saja untuk memperbarui data secara langsung.</p>
            </div>
            <span class="tag">{{ $experiences->count() }} data</span>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Peran</th>
                        <th>Organisasi</th>
                        <th class="col-date">Periode</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($experiences as $experience)
                        <tr>
                            <td>
                                <span class="admin-project-title">{{ $experience->role }}</span>
                                <p class="admin-project-desc">{{ \Illuminate\Support\Str::limit($experience->description, 95) }}</p>
                            </td>
                            <td>{{ $experience->organization }}</td>
                            <td class="col-date">{{ str_replace('—', '-', $experience->period) }}</td>
                            <td class="col-actions">
                                <div class="admin-actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        data-edit-toggle="edit-experience-{{ $experience->id }}"
                                        aria-expanded="false"
                                        aria-controls="edit-experience-{{ $experience->id }}"
                                    >
                                        Edit
                                    </button>
                                    <form
                                        action="{{ route('post.experiences.destroy', $experience) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus pengalaman ini?');"
                                        style="margin: 0; display: inline;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-experience-{{ $experience->id }}" class="inline-edit-row" hidden>
                            <td colspan="4">
                                <form action="{{ route('post.experiences.update', $experience) }}" method="POST" data-loading-text="Menyimpan...">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label for="exp_role_{{ $experience->id }}" class="form-label">Peran / Posisi</label>
                                            <input type="text" id="exp_role_{{ $experience->id }}" name="role" class="form-control" value="{{ $experience->role }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exp_org_{{ $experience->id }}" class="form-label">Organisasi / Instansi</label>
                                            <input type="text" id="exp_org_{{ $experience->id }}" name="organization" class="form-control" value="{{ $experience->organization }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exp_period_{{ $experience->id }}" class="form-label">Periode</label>
                                            <input type="text" id="exp_period_{{ $experience->id }}" name="period" class="form-control" value="{{ str_replace('—', '-', $experience->period) }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exp_sort_{{ $experience->id }}" class="form-label">Urutan Tampil</label>
                                            <input type="number" id="exp_sort_{{ $experience->id }}" name="sort_order" min="0" class="form-control" value="{{ $experience->sort_order }}">
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-top: 1rem;">
                                        <label for="exp_desc_{{ $experience->id }}" class="form-label">Deskripsi</label>
                                        <textarea id="exp_desc_{{ $experience->id }}" name="description" rows="3" class="form-control" required>{{ $experience->description }}</textarea>
                                    </div>

                                    <div class="btn-group" style="margin-top: 1rem;">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                        <button type="button" class="btn btn-secondary btn-sm" data-edit-toggle="edit-experience-{{ $experience->id }}">Batal</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada data pengalaman. Tambahkan pengalaman pertama melalui formulir di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
