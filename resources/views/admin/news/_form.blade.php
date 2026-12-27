@php
    $isEdit = $news->exists;
    $selectedStatus = (string) old('status', $news->status ?? 'published');
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}"
      class="admin-card admin-form-card">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-form-head">
        <h2>Konten Berita</h2>
        <p class="form-hint">Kolom bertanda <span class="admin-required" aria-hidden="true">*</span> wajib diisi.</p>
    </div>

    <div class="admin-form-grid">
        <div class="admin-field">
            <label class="form-label" for="title">Judul Berita <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="title"
                   name="title"
                   type="text"
                   class="input-field @error('title') admin-input-error @enderror"
                   value="{{ old('title', $news->title) }}"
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
                   value="{{ old('slug', $news->slug) }}"
                   maxlength="180"
                   placeholder="Kosongkan untuk dibuat otomatis dari judul"
                   aria-describedby="slug-hint">
            <p class="form-hint" id="slug-hint">Boleh diubah manual. Gunakan huruf kecil, angka, dan tanda hubung.</p>
            @error('slug')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="category">Kategori</label>
            <input id="category"
                   name="category"
                   type="text"
                   class="input-field @error('category') admin-input-error @enderror"
                   value="{{ old('category', $news->category) }}"
                   maxlength="50"
                   placeholder="Contoh: Kabar Kampus">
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
                   value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}">
            @error('published_at')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label class="form-label" for="excerpt">Ringkasan Singkat</label>
            <textarea id="excerpt"
                      name="excerpt"
                      class="input-field admin-textarea @error('excerpt') admin-input-error @enderror"
                      rows="3"
                      maxlength="255"
                      placeholder="Ringkasan maksimal 255 karakter untuk kartu berita.">{{ old('excerpt', $news->excerpt) }}</textarea>
            @error('excerpt')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label class="form-label" for="content">Isi Berita <span class="admin-required" aria-hidden="true">*</span></label>
            <textarea id="content"
                      name="content"
                      class="input-field admin-textarea @error('content') admin-input-error @enderror"
                      rows="12"
                      required>{{ old('content', $news->content) }}</textarea>
            <p class="form-hint">Pisahkan paragraf dengan satu baris kosong.</p>
            @error('content')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <x-admin.image-field
            name="thumbnail_path"
            label="Gambar Utama Berita"
            :value="$news->thumbnail_path"
            :images="$images"
            :required="false"
            :preview-alt="'Pratinjau gambar berita '.($news->title ?: 'baru')" />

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
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</span>
        </button>
        <a class="btn btn-outline" href="{{ route('admin.news.index') }}">Batal</a>
    </div>
</form>
