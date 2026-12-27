<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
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
            'category' => $this->filled('category') ? trim((string) $this->input('category')) : null,
            'published_at' => $this->filled('published_at') ? $this->input('published_at') : null,
        ]);
    }

    /**
     * Aturan validasi pengumuman sesuai panjang kolom aktual tabel announcements.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('announcements', 'slug')->ignore($this->currentId())],
            'category' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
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
            'title' => 'judul pengumuman',
            'slug' => 'slug',
            'category' => 'kategori',
            'content' => 'isi pengumuman',
            'published_at' => 'tanggal terbit',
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
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'max' => ':Attribute maksimal :max karakter.',
            'slug.unique' => 'Slug sudah digunakan oleh pengumuman lain. Silakan gunakan slug berbeda.',
            'status.in' => 'Status publikasi yang dipilih tidak valid.',
        ];
    }

    /**
     * ID pengumuman yang sedang diperbarui (null saat membuat data baru).
     */
    private function currentId(): ?int
    {
        $routeParameter = $this->route('announcement');

        if ($routeParameter instanceof Announcement) {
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

        while (Announcement::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
