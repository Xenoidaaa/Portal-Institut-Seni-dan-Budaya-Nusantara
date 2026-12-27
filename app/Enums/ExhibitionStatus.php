<?php

namespace App\Enums;

enum ExhibitionStatus: string
{
    case SedangBerlangsung = 'sedang_berlangsung';
    case AkanDatang = 'akan_datang';
    case Selesai = 'selesai';

    /**
     * Label status berbahasa Indonesia untuk tampilan publik maupun admin.
     */
    public function label(): string
    {
        return match ($this) {
            self::SedangBerlangsung => 'Sedang Berlangsung',
            self::AkanDatang => 'Akan Datang',
            self::Selesai => 'Selesai',
        };
    }

    /**
     * Kelas badge CSS yang dipakai pada halaman publik.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::SedangBerlangsung => 'badge-active',
            self::AkanDatang => 'badge-upcoming',
            self::Selesai => 'badge-ended',
        };
    }

    /**
     * Warna aksen status mengikuti palet desain galeri gelap.
     */
    public function color(): string
    {
        return match ($this) {
            self::SedangBerlangsung => '#10b981',
            self::AkanDatang => '#c8a97e',
            self::Selesai => '#a8a29e',
        };
    }

    /**
     * Pilihan status untuk form/dropdown admin dalam format nilai => label.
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
