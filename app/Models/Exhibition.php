<?php

namespace App\Models;

use App\Enums\ExhibitionStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'status',
        'start_date',
        'end_date',
        'opening_hours',
        'location',
        'curator',
        'ticket_info',
        'description',
        'poster_path',
        'is_featured',
    ];

    /**
     * Nilai default yang selaras dengan default kolom database.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'akan_datang',
        'is_featured' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ExhibitionStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Karya yang dipamerkan dalam agenda pameran ini.
     */
    public function artworks(): HasMany
    {
        return $this->hasMany(Artwork::class);
    }
}
