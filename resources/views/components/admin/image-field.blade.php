@props([
    'name',
    'label',
    'value' => null,
    'images' => [],
    'required' => false,
    'hint' => 'Masukkan path relatif (mis. images/nama-file.jpg) atau URL https:// yang valid, atau pilih cepat dari pustaka gambar.',
    'previewAlt' => 'Pratinjau gambar',
])

@php
    $fieldId = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $pickerId = $fieldId.'-picker';
    $currentValue = (string) old($name, $value ?? '');
    $assetBase = rtrim(asset('/'), '/');
@endphp

<div class="admin-field admin-field-full"
     x-data="{
        value: @js($currentValue),
        broken: false,
        get previewUrl() {
            const v = (this.value || '').trim();
            if (!v) return '';
            if (/^(https?:)?\/\//i.test(v)) return v;
            return @js($assetBase) + '/' + v.replace(/^\/+/, '');
        },
        pick(event) {
            if (event.target.value) {
                this.value = event.target.value;
                this.broken = false;
            }
        }
     }">
    <label class="form-label" for="{{ $fieldId }}">{{ $label }}@if ($required) <span class="admin-required" aria-hidden="true">*</span>@endif</label>

    <div class="admin-image-field">
        <div class="admin-image-inputs">
            <div>
                <label class="sr-only" for="{{ $pickerId }}">Pilih cepat {{ strtolower($label) }} dari pustaka gambar</label>
                <select id="{{ $pickerId }}" class="select-field" @change="pick($event)">
                    <option value="">Pilih cepat dari pustaka gambar...</option>
                    @foreach ($images as $path => $fileLabel)
                        <option value="{{ $path }}">{{ $fileLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <input id="{{ $fieldId }}"
                       name="{{ $name }}"
                       type="text"
                       class="input-field @error($name) admin-input-error @enderror"
                       value="{{ $currentValue }}"
                       x-model="value"
                       @input="broken = false"
                       placeholder="images/nama-file.jpg atau https://..."
                       autocomplete="off"
                       aria-describedby="{{ $fieldId }}-hint"
                       @if ($required) required @endif>
            </div>
        </div>

        <p class="form-hint" id="{{ $fieldId }}-hint">{{ $hint }}</p>

        @error($name)
            <p class="admin-field-error" role="alert">{{ $message }}</p>
        @enderror

        <figure class="admin-image-preview" x-show="previewUrl !== '' && !broken" x-cloak>
            <img :src="previewUrl" :alt="@js($previewAlt)" x-on:error="broken = true">
            <figcaption>Pratinjau gambar aktif</figcaption>
        </figure>

        <p class="admin-image-broken" x-show="previewUrl !== '' && broken" x-cloak role="status">
            Pratinjau tidak dapat dimuat. Periksa kembali path atau URL gambar.
        </p>
    </div>
</div>
