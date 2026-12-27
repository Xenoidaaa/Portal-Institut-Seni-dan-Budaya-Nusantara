<?php

namespace App\Http\Requests\Admin;

use App\Enums\ExhibitionStatus;
use App\Models\Exhibition;
use App\Rules\SafeImageSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExhibitionRequest extends FormRequest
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
            'opening_hours' => $this->filled('opening_hours') ? trim((string) $this->input('opening_hours')) : null,
            'curator' => $this->filled('curator') ? trim((string) $this->input('curator')) : null,
            'ticket_info' => $this->filled('ticket_info') ? trim((string) $this->input('ticket_info')) : null,
            'poster_path' => $this->filled('poster_path') ? trim((string) $this->input('poster_path')) : null,
        ]);
    }

    /**
     * Aturan validasi pameran sesuai panjang kolom aktual tabel exhibitions.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('exhibitions', 'slug')->ignore($this->currentId())],
            'status' => ['required', Rule::enum(ExhibitionStatus::class)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'curator' => ['nullable', 'string', 'max:100'],
            'ticket_info' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'poster_path' => ['nullable', 'string', 'max:255', new SafeImageSource],
            'is_featured' => ['boolean'],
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
            'title' => 'judul pameran',
            'slug' => 'slug',
            'status' => 'status pameran',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'opening_hours' => 'jam kunjungan',
            'location' => 'lokasi',
            'curator' => 'kurator',
            'ticket_info' => 'informasi tiket',
            'description' => 'deskripsi',
            'poster_path' => 'sumber poster',
            'is_featured' => 'status unggulan',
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
            'boolean' => ':Attribute tidak valid.',
            'max' => ':Attribute maksimal :max karakter.',
            'slug.unique' => 'Slug sudah digunakan oleh pameran lain. Silakan gunakan slug berbeda.',
            'status.enum' => 'Status pameran yang dipilih tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        ];
    }

    /**
     * ID pameran yang sedang diperbarui (null saat membuat data baru).
     */
    private function currentId(): ?int
    {
        $routeParameter = $this->route('exhibition');

        if ($routeParameter instanceof Exhibition) {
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

        while (Exhibition::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
