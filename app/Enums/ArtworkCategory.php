<?php

namespace App\Enums;

enum ArtworkCategory: string
{
    case SeniRupa = 'seni_rupa';
    case Patung = 'patung';
    case Kriya = 'kriya';
    case Fotografi = 'fotografi';
    case Instalasi = 'instalasi';
    case Multimedia = 'multimedia';

    /**
     * Label kategori berbahasa Indonesia untuk tampilan publik maupun admin.
     */
    public function label(): string
    {
        return match ($this) {
            self::SeniRupa => 'Seni Rupa',
            self::Patung => 'Patung',
            self::Kriya => 'Kriya',
            self::Fotografi => 'Fotografi',
            self::Instalasi => 'Instalasi',
            self::Multimedia => 'Multimedia',
        };
    }

    /**
     * Kelas badge CSS yang dipakai pada kartu karya.
     */
    public function badgeClass(): string
    {
        return 'badge-cat';
    }

    /**
     * Pilihan kategori untuk form/dropdown admin dalam format nilai => label.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
