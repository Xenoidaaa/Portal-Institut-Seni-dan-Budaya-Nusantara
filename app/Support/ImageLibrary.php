<?php

namespace App\Support;

class ImageLibrary
{
    /**
     * Daftar gambar publik yang tersedia di public/images untuk pemilih cepat admin.
     *
     * @return array<string, string> path relatif => label
     */
    public static function options(): array
    {
        $directory = public_path('images');

        if (! is_dir($directory)) {
            return [];
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $options = [];

        foreach (scandir($directory) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $fullPath = $directory.DIRECTORY_SEPARATOR.$file;

            if (! is_file($fullPath)) {
                continue;
            }

            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if (! in_array($extension, $allowedExtensions, true)) {
                continue;
            }

            $options['images/'.$file] = $file;
        }

        ksort($options);

        return $options;
    }
}
