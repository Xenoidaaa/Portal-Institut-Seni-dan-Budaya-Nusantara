<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArtworkCategory;
use App\Models\Artwork;
use App\Rules\SafeImageSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArtworkRequest extends FormRequest
{
    /**
     * Hanya admin terautentikasi yang boleh mengirim data.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Siapkan slug otomatis dan normalisasi nilai opsional sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $slugInput = trim((string) $this->input('slug'));

        $this->merge([
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : $this->generateUniqueSlug((string) $this->input('title')),
            'is_featured' => $this->boolean('is_featured'),
            'exhibition_id' => $this->filled('exhibition_id') ? $this->input('exhibition_id') : null,
            'medium' => $this->filled('medium') ? trim((string) $this->input('medium')) : null,
            'dimensions' => $this->filled('dimensions') ? trim((string) $this->input('dimensions')) : null,
        ]);
    }

    /**
     * Aturan validasi karya sesuai panjang kolom aktual tabel artworks.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('artworks', 'slug')->ignore($this->currentId())],
            'artist_name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::enum(ArtworkCategory::class)],
            'year' => ['required', 'integer', 'between:1900,2100'],
            'medium' => ['nullable', 'string', 'max:100'],
            'dimensions' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string'],
            'exhibition_id' => ['nullable', 'integer', Rule::exists('exhibitions', 'id')],
            'image_path' => ['required', 'string', 'max:255', new SafeImageSource],
            'is_featured' => ['boolean'],
            'status' => ['required', 'string', Rule::in(['published', 'draft'])],
        ];
    }

    /**
     * Nama atribut berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul karya',
            'slug' => 'slug',
            'artist_name' => 'nama seniman',
            'category' => 'kategori',
            'year' => 'tahun pembuatan',
            'medium' => 'medium',
            'dimensions' => 'dimensi',
            'description' => 'deskripsi',
            'exhibition_id' => 'pameran terkait',
            'image_path' => 'sumber gambar',
            'is_featured' => 'status unggulan',
            'status' => 'status publikasi',
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'boolean' => ':Attribute tidak valid.',
            'max' => ':Attribute maksimal :max karakter.',
            'between' => ':Attribute harus berada di antara :min dan :max.',
            'slug.unique' => 'Slug sudah digunakan oleh karya lain. Silakan gunakan slug berbeda.',
            'category.enum' => 'Kategori karya yang dipilih tidak valid.',
            'status.in' => 'Status publikasi yang dipilih tidak valid.',
            'exhibition_id.exists' => 'Pameran yang dipilih tidak ditemukan.',
        ];
    }

    /**
     * ID karya yang sedang diperbarui (null saat membuat data baru).
     */
    private function currentId(): ?int
    {
        $routeParameter = $this->route('artwork');

        if ($routeParameter instanceof Artwork) {
            return (int) $routeParameter->getKey();
        }

        return is_numeric($routeParameter) ? (int) $routeParameter : null;
    }

    /**
     * Buat slug unik dari judul bila kolom slug dikosongkan.
     */
    private function generateUniqueSlug(string $title): string
    {
        $base = mb_substr(Str::slug($title), 0, 160);

        if ($base === '') {
            return '';
        }

        $slug = $base;
        $counter = 2;
        $ignoreId = $this->currentId();

        while (Artwork::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
