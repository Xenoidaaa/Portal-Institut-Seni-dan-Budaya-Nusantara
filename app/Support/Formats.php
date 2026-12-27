<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class Formats
{
    /**
     * @var array<int, string>
     */
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTHS_SHORT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Format tanggal Indonesia, mis. "22 Desember 2026" atau "22 Des 2026".
     */
    public static function date(?CarbonInterface $date, bool $short = false): string
    {
        if ($date === null) {
            return '-';
        }

        $months = $short ? self::MONTHS_SHORT : self::MONTHS;

        return $date->day.' '.$months[$date->month].' '.$date->year;
    }

    /**
     * Format rentang tanggal pameran, mis. "12–28 Jan 2027" atau "18 Des 2026 – 10 Jan 2027".
     */
    public static function dateRange(?CarbonInterface $start, ?CarbonInterface $end): string
    {
        if ($start === null && $end === null) {
            return '-';
        }

        if ($start === null) {
            return self::date($end, true);
        }

        if ($end === null) {
            return self::date($start, true);
        }

        if ($start->equalTo($end)) {
            return self::date($start, true);
        }

        if ($start->year === $end->year) {
            if ($start->month === $end->month) {
                return $start->day.'–'.$end->day.' '.self::MONTHS_SHORT[$start->month].' '.$start->year;
            }

            return $start->day.' '.self::MONTHS_SHORT[$start->month].' – '.$end->day.' '.self::MONTHS_SHORT[$end->month].' '.$start->year;
        }

        return self::date($start, true).' – '.self::date($end, true);
    }

    /**
     * Kelas badge untuk kategori pengumuman.
     */
    public static function announcementBadge(?string $category): string
    {
        return match (Str::lower((string) $category)) {
            'penerimaan' => 'badge-penerimaan',
            'kuratorial' => 'badge-kuratorial',
            'akademik' => 'badge-akademik',
            default => 'badge-umum',
        };
    }

    /**
     * Memecah teks multi-paragraf menjadi daftar paragraf bersih untuk escaping Blade.
     *
     * @return list<string>
     */
    public static function paragraphs(?string $text): array
    {
        $text = trim((string) $text);

        if ($text === '') {
            return [];
        }

        $parts = preg_split('/\R{2,}/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $part) => $part !== ''));
    }
}
