@php
    $isEdit = $exhibition->exists;
    $selectedStatus = (string) old('status', $exhibition->status?->value ?? \App\Enums\ExhibitionStatus::AkanDatang->value);
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.exhibitions.update', $exhibition) : route('admin.exhibitions.store') }}"
      class="admin-card admin-form-card">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="admin-form-head">
        <h2>Informasi Pameran</h2>
        <p class="form-hint">Kolom bertanda <span class="admin-required" aria-hidden="true">*</span> wajib diisi.</p>
    </div>

    <div class="admin-form-grid">
        <div class="admin-field">
            <label class="form-label" for="title">Judul Pameran <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="title"
                   name="title"
                   type="text"
                   class="input-field @error('title') admin-input-error @enderror"
                   value="{{ old('title', $exhibition->title) }}"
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
                   value="{{ old('slug', $exhibition->slug) }}"
                   maxlength="180"
                   placeholder="Kosongkan untuk dibuat otomatis dari judul"
                   aria-describedby="slug-hint">
            <p class="form-hint" id="slug-hint">Boleh diubah manual. Gunakan huruf kecil, angka, dan tanda hubung.</p>
            @error('slug')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="status">Status Pameran <span class="admin-required" aria-hidden="true">*</span></label>
            <select id="status" name="status" class="select-field @error('status') admin-input-error @enderror" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="location">Lokasi / Ruang Pamer <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="location"
                   name="location"
                   type="text"
                   class="input-field @error('location') admin-input-error @enderror"
                   value="{{ old('location', $exhibition->location) }}"
                   maxlength="150"
                   placeholder="Contoh: Galeri Utama ISBN"
                   required>
            @error('location')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="start_date">Tanggal Mulai <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="start_date"
                   name="start_date"
                   type="date"
                   class="input-field @error('start_date') admin-input-error @enderror"
                   value="{{ old('start_date', $exhibition->start_date?->format('Y-m-d')) }}"
                   required>
            @error('start_date')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="end_date">Tanggal Selesai <span class="admin-required" aria-hidden="true">*</span></label>
            <input id="end_date"
                   name="end_date"
                   type="date"
                   class="input-field @error('end_date') admin-input-error @enderror"
                   value="{{ old('end_date', $exhibition->end_date?->format('Y-m-d')) }}"
                   required>
            @error('end_date')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="opening_hours">Jam Kunjungan</label>
            <input id="opening_hours"
                   name="opening_hours"
                   type="text"
                   class="input-field @error('opening_hours') admin-input-error @enderror"
                   value="{{ old('opening_hours', $exhibition->opening_hours) }}"
                   maxlength="100"
                   placeholder="Contoh: Selasa–Minggu, 09.00–17.00 WIB">
            @error('opening_hours')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="curator">Kurator</label>
            <input id="curator"
                   name="curator"
                   type="text"
                   class="input-field @error('curator') admin-input-error @enderror"
                   value="{{ old('curator', $exhibition->curator) }}"
                   maxlength="100"
                   placeholder="Nama kurator (opsional)">
            @error('curator')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="form-label" for="ticket_info">Informasi Tiket</label>
            <input id="ticket_info"
                   name="ticket_info"
                   type="text"
                   class="input-field @error('ticket_info') admin-input-error @enderror"
                   value="{{ old('ticket_info', $exhibition->ticket_info) }}"
                   maxlength="100"
                   placeholder="Contoh: Gratis / Reservasi daring">
            @error('ticket_info')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label class="form-label" for="description">Deskripsi Pameran <span class="admin-required" aria-hidden="true">*</span></label>
            <textarea id="description"
                      name="description"
                      class="input-field admin-textarea @error('description') admin-input-error @enderror"
                      rows="7"
                      required>{{ old('description', $exhibition->description) }}</textarea>
            @error('description')
                <p class="admin-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <x-admin.image-field
            name="poster_path"
            label="Poster Pameran"
            :value="$exhibition->poster_path"
            :images="$images"
            :required="false"
            :preview-alt="'Pratinjau poster '.($exhibition->title ?: 'pameran baru')" />

        <div class="admin-field admin-field-full">
            <label class="admin-checkbox-row" for="is_featured">
                <input id="is_featured"
                       name="is_featured"
                       type="checkbox"
                       value="1"
                       class="admin-checkbox"
                       @checked(old('is_featured', $exhibition->is_featured))>
                <span>
                    <strong>Tandai sebagai pameran unggulan</strong>
                    <small class="form-hint">Pameran unggulan diprioritaskan tampil pada sorotan beranda.</small>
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
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pameran' }}</span>
        </button>
        <a class="btn btn-outline" href="{{ route('admin.exhibitions.index') }}">Batal</a>
    </div>
</form>
