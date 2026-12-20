@php
    $isEdit = isset($project);
    $currentType = old('project_type', $isEdit ? $project->project_type : 'actual');
    $currentCategory = (string) old('category_id', $isEdit ? $project->category_id : '');
    $currentStatus = old('status', $isEdit ? $project->status : 'draft');
    $currentFeatured = old('is_featured', $isEdit ? $project->is_featured : false);
    $currentDate = old(
        'project_date',
        $isEdit && $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : ''
    );
@endphp

<div class="form-section">
    <h2 class="form-section-title">Informasi Dasar</h2>
    @unless ($isEdit)
        <p class="form-section-desc">Tuliskan judul yang jelas serta ringkasan singkat mengenai fungsi dan peranmu di proyek ini.</p>
    @endunless

    <div class="form-group">
        <label for="title" class="form-label">
            Judul Project <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="title"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="Contoh: SteamRent Game Rental"
            value="{{ old('title', $isEdit ? $project->title : '') }}"
            required
        >
        @unless ($isEdit)
            <small class="form-hint">Minimal 5 karakter.</small>
        @endunless
        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="description" class="form-label">
            Deskripsi Project <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <textarea
            id="description"
            name="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="5"
            placeholder="Jelaskan masalah yang diselesaikan, teknologi yang dipakai, dan bagian yang kamu kerjakan..."
            required
        >{{ old('description', $isEdit ? $project->description : '') }}</textarea>
        @unless ($isEdit)
            <small class="form-hint">Minimal 10 karakter.</small>
        @endunless
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-section">
    <h2 class="form-section-title">Klasifikasi &amp; Visibilitas</h2>
    @unless ($isEdit)
        <p class="form-section-desc">Atur pengelompokan proyek di katalog publik maupun response REST API.</p>
    @endunless

    <div class="form-grid-2">
        <div class="form-group">
            <label for="project_type" class="form-label">Tipe Proyek</label>
            <select id="project_type" name="project_type" class="form-control @error('project_type') is-invalid @enderror">
                <option value="actual" {{ $currentType === 'actual' ? 'selected' : '' }}>Selected Work (Proyek Nyata)</option>
                <option value="planned" {{ $currentType === 'planned' ? 'selected' : '' }}>In Planning (Tahap Perencanaan)</option>
                <option value="sample" {{ $currentType === 'sample' ? 'selected' : '' }}>Practice &amp; Demo</option>
            </select>
            @error('project_type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id" class="form-label">
                Kategori <span class="optional-mark">(opsional)</span>
            </label>
            <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $currentCategory === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="technology" class="form-label">
                Teknologi Utama <span class="optional-mark">(opsional)</span>
            </label>
            <input
                type="text"
                id="technology"
                name="technology"
                class="form-control @error('technology') is-invalid @enderror"
                placeholder="Contoh: Laravel, PHP, Java, Kotlin"
                value="{{ old('technology', $isEdit ? $project->technology : '') }}"
            >
            @error('technology')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="project_date" class="form-label">
                Tanggal Proyek <span class="optional-mark">(opsional)</span>
            </label>
            <input
                type="date"
                id="project_date"
                name="project_date"
                class="form-control @error('project_date') is-invalid @enderror"
                value="{{ $currentDate }}"
            >
            @error('project_date')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="status" class="form-label">
                Status <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft (Hanya admin)</option>
                <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Published (Tampil publik)</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" style="display: flex; align-items: flex-end;">
            @if ($isEdit)
                <input type="hidden" name="is_featured" value="0">
            @endif
            <label for="is_featured" style="display: inline-flex; align-items: center; gap: 0.55rem; min-height: 44px; cursor: pointer; font-weight: 600;">
                <input
                    id="is_featured"
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    {{ $currentFeatured ? 'checked' : '' }}
                    style="width: 1.15rem; height: 1.15rem; accent-color: var(--accent);"
                >
                <span>Tampilkan di Selected Projects (Home)</span>
            </label>
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="form-section-title">Tautan &amp; Media</h2>
    @unless ($isEdit)
        <p class="form-section-desc">Masukkan tautan GitHub Repository atau Live Demo jika memang tersedia.</p>
    @endunless

    <div class="form-grid-2" style="margin-bottom: 1.15rem;">
        <div class="form-group">
            <label for="repository_url" class="form-label">
                URL GitHub Repository <span class="optional-mark">(opsional)</span>
            </label>
            <input
                type="url"
                id="repository_url"
                name="repository_url"
                class="form-control @error('repository_url') is-invalid @enderror"
                placeholder="https://github.com/istmaa/..."
                value="{{ old('repository_url', $isEdit ? $project->repository_url : '') }}"
            >
            @error('repository_url')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="live_url" class="form-label">
                URL Live Demo <span class="optional-mark">(opsional)</span>
            </label>
            <input
                type="url"
                id="live_url"
                name="live_url"
                class="form-control @error('live_url') is-invalid @enderror"
                placeholder="https://..."
                value="{{ old('live_url', $isEdit ? $project->live_url : '') }}"
            >
            @error('live_url')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    @if ($isEdit && $project->thumbnailUrl())
        <div class="form-group">
            <span class="form-label">Gambar Sampul Saat Ini</span>
            <img
                src="{{ $project->thumbnailUrl() }}"
                alt="{{ $project->coverAltText() }}"
                width="1200"
                height="675"
                style="max-width: 280px; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--line); display: block;"
            >
        </div>
    @endif

    <div class="form-group">
        <label for="thumbnail" class="form-label">
            {{ $isEdit && $project->thumbnail ? 'Ganti Gambar Sampul' : 'Gambar Sampul (Thumbnail)' }}
        </label>
        <input
            type="file"
            id="thumbnail"
            name="thumbnail"
            class="form-control @error('thumbnail') is-invalid @enderror"
            accept="image/*"
        >
        <small class="form-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2MB, dimensi minimal 400x300 px (disarankan rasio 16:9).</small>
        @error('thumbnail')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>
