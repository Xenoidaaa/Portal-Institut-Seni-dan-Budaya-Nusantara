@php
    $isEdit = $announcement->exists;
    $selectedStatus = (string) old('status', $announcement->status ?? 'published');
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
      class="admin-card admin-form-card">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-form-head">
        <h2>Konten Pengumuman</h2>
        <p class="form-hint">Kolom bertanda <span class="admin-required" aria-hidden="true">*</span> wajib diisi.</p>
    </div>

    <div class="admin-form-grid">
        <div class="admin-field">
            <label class="form-label" for="title">Judul Pengumuman <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="title"
                   name="title"
                   type="text"
                   class="input-field @error('title') admin-input-error @enderror"
                   value="{{ old('title', $announcement->title) }}"
                   maxlength="150"
                   required>
            @error('title')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="slug">Slug URL</label>
            <input id="slug"
                   name="slug"
                   type="text"
                   class="input-field @error('slug') admin-input-error @enderror"
                   value="{{ old('slug', $announcement->slug) }}"
                   maxlength="180"
                   placeholder="Kosongkan untuk dibuat otomatis dari judul"
                   aria-describedby="slug-hint">
            <p class="form-hint" id="slug-hint">Boleh diubah manual. Gunakan huruf kecil, angka, dan tanda hubung.</p>
            @error('slug')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="category">Kategori <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="category"
                   name="category"
                   type="text"
                   class="input-field @error('category') admin-input-error @enderror"
                   value="{{ old('category', $announcement->category) }}"
                   maxlength="50"
                   list="announcement-categories"
                   placeholder="Contoh: Akademik"
                   required>
            <datalist id="announcement-categories">
                <option value="Akademik"></option>
                <option value="Penerimaan"></option>
                <option value="Kuratorial"></option>
                <option value="Umum"></option>
            </datalist>
            @error('category')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="published_at">Tanggal Terbit</label>
            <input id="published_at"
                   name="published_at"
                   type="date"
                   class="input-field @error('published_at') admin-input-error @enderror"
                   value="{{ old('published_at', $announcement->published_at?->format('Y-m-d')) }}">
            @error('published_at')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label class="form-label" for="content">Isi Pengumuman <span class="admin-required" aria-hidden="true">*</span></label>
            <textarea id="content"
                      name="content"
                      class="input-field admin-textarea @error('content') admin-input-error @enderror"
                      rows="12"
                      required>{{ old('content', $announcement->content) }}</textarea>
            <p class="form-hint">Pisahkan paragraf dengan satu baris kosong.</p>
            @error('content')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="status">Status Publikasi <span class="admin-required" aria-hidden="true">*</span></label>
            <select id="status" name="status" class="select-field @error('status') admin-input-error @enderror" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">
            <x-icon name="save" class="icon icon-18" />
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
        </button>
        <a class="btn btn-outline" href="{{ route('admin.announcements.index') }}">Batal</a>
    </div>
</form>
