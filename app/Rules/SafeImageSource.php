<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeImageSource implements ValidationRule
{
    /**
     * Menerima path relatif yang aman di folder aset publik atau URL http/https valid.
     * Menolak skema berbahaya seperti javascript:, data:, serta path traversal.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Sumber gambar tidak valid.');

            return;
        }

        $value = trim($value);

        if ($value === '') {
            $fail('Sumber gambar tidak boleh kosong.');

            return;
        }

        if (preg_match('/[\x00-\x1F\x7F\s]/', $value) === 1) {
            $fail('Sumber gambar tidak boleh memuat spasi atau karakter kontrol.');

            return;
        }

        // Jika memiliki skema (mis. http:, https:, javascript:, data:), hanya izinkan http/https.
        if (preg_match('/^[a-z][a-z0-9+.\-]*:/i', $value) === 1) {
            $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

            if (! in_array($scheme, ['http', 'https'], true) || filter_var($value, FILTER_VALIDATE_URL) === false) {
                $fail('URL gambar harus menggunakan protokol http atau https yang valid.');
            }

            return;
        }

        if (str_starts_with($value, '//')) {
            $fail('URL gambar harus diawali dengan http:// atau https://.');

            return;
        }

        $relative = ltrim($value, '/');

        if (str_contains($relative, '..') || str_contains($relative, '\\')) {
            $fail('Path gambar tidak boleh memuat ".." atau karakter yang tidak aman.');

            return;
        }

        if (preg_match('#^(images|assets|storage)/[A-Za-z0-9._\-/]+$#', $relative) !== 1) {
            $fail('Sumber gambar harus berupa path aman di folder images, assets, atau storage, maupun URL http/https yang valid.');
        }
    }
}
