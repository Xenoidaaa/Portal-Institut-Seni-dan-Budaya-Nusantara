@php
    $isEdit = $artwork->exists;
    $selectedCategory = (string) old('category', $artwork->category?->value ?? '');
    $selectedExhibition = (string) old('exhibition_id', $artwork->exhibition_id ?? '');
    $selectedStatus = (string) old('status', $artwork->status ?? 'published');
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.artworks.update', $artwork) : route('admin.artworks.store') }}"
      class="admin-card admin-form-card">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-form-head">
        <h2>Informasi Karya</h2>
        <p class="form-hint">Kolom bertanda <span class="admin-required" aria-hidden="true">*</span> wajib diisi.</p>
    </div>

    <div class="admin-form-grid">
        <div class="admin-field">
            <label class="form-label" for="title">Judul Karya <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="title"
                   name="title"
                   type="text"
                   class="input-field @error('title') admin-input-error @enderror"
                   value="{{ old('title', $artwork->title) }}"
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
                   value="{{ old('slug', $artwork->slug) }}"
                   maxlength="180"
                   placeholder="Kosongkan untuk dibuat otomatis dari judul"
                   aria-describedby="slug-hint">
            <p class="form-hint" id="slug-hint">Boleh diubah manual. Gunakan huruf kecil, angka, dan tanda hubung.</p>
            @error('slug')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="artist_name">Nama Seniman <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="artist_name"
                   name="artist_name"
                   type="text"
                   class="input-field @error('artist_name') admin-input-error @enderror"
                   value="{{ old('artist_name', $artwork->artist_name) }}"
                   maxlength="120"
                   required>
            @error('artist_name')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="category">Kategori <span class="admin-required" aria-hidden="true">*</span></label>
            <select id="category" name="category" class="select-field @error('category') admin-input-error @enderror" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $value => $label)
                    <option value="{{ $value }}" @selected($selectedCategory === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="year">Tahun Pembuatan <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="year"
                   name="year"
                   type="number"
                   class="input-field @error('year') admin-input-error @enderror"
                   value="{{ old('year', $artwork->year ?? now()->year) }}"
                   min="1900"
                   max="2100"
                   step="1"
                   required>
            @error('year')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="medium">Medium / Bahan</label>
            <input id="medium"
                   name="medium"
                   type="text"
                   class="input-field @error('medium') admin-input-error @enderror"
                   value="{{ old('medium', $artwork->medium) }}"
                   maxlength="100"
                   placeholder="Contoh: Akrilik di atas kanvas">
            @error('medium')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="dimensions">Dimensi</label>
            <input id="dimensions"
                   name="dimensions"
                   type="text"
                   class="input-field @error('dimensions') admin-input-error @enderror"
                   value="{{ old('dimensions', $artwork->dimensions) }}"
                   maxlength="80"
                   placeholder="Contoh: 120 x 90 cm">
            @error('dimensions')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="exhibition_id">Pameran Terkait (opsional)</label>
            <select id="exhibition_id" name="exhibition_id" class="select-field @error('exhibition_id') admin-input-error @enderror">
                <option value="">Tidak terkait pameran</option>
                @foreach ($exhibitions as $exhibition)
                    <option value="{{ $exhibition->id }}" @selected($selectedExhibition === (string) $exhibition->id)>{{ $exhibition->title }}</option>
                @endforeach
            </select>
            @error('exhibition_id')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="status">Status Publikasi <span class="admin-required" aria-hidden="true">*</span></label>
            <select id="status" name="status" class="select-field @error('status') admin-input-error @enderror" required>
                <option value="published" @selected($selectedStatus === 'published')>Terbit</option>
                <option value="draft" @selected($selectedStatus === 'draft')>Draf</option>
            </select>
            @error('status')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label class="form-label" for="description">Deskripsi Kuratorial <span class="admin-required" aria-hidden="true">*</span></label>
            <textarea id="description"
                      name="description"
                      class="input-field admin-textarea @error('description') admin-input-error @enderror"
                      rows="7"
                      required>{{ old('description', $artwork->description) }}</textarea>
            @error('description')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <x-admin.image-field
            name="image_path"
            label="Gambar Karya"
            :value="$artwork->image_path"
            :images="$images"
            :required="true"
            :preview-alt="'Pratinjau gambar karya '.($artwork->title ?: 'baru')" />

        <div class="admin-field admin-field-full">
            <label class="admin-checkbox-row" for="is_featured">
                <input id="is_featured"
                       name="is_featured"
                       type="checkbox"
                       value="1"
                       class="admin-checkbox"
                       @checked(old('is_featured', $artwork->is_featured))>
                <span>
                    <strong>Tandai sebagai karya unggulan</strong>
                    <small class="form-hint">Karya unggulan diprioritaskan tampil di beranda dan galeri.</small>
                </span>
            </label>
            @error('is_featured')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">
            <x-icon name="save" class="icon icon-18" />
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karya' }}</span>
        </button>
        <a class="btn btn-outline" href="{{ route('admin.artworks.index') }}">Batal</a>
    </div>
</form>
