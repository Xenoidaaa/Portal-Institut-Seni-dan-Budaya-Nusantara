<?php

namespace App\Models;

use App\Enums\ArtworkCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artwork extends Model
{
    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'exhibition_id',
        'title',
        'slug',
        'artist_name',
        'category',
        'year',
        'medium',
        'dimensions',
        'description',
        'image_path',
        'is_featured',
        'status',
    ];

    /**
     * Nilai default yang selaras dengan default kolom database.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_featured' => false,
        'status' => 'published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ArtworkCategory::class,
            'year' => 'integer',
            'is_featured' => 'boolean',
            'exhibition_id' => 'integer',
        ];
    }

    /**
     * Agenda pameran tempat karya ini dipamerkan (opsional).
     */
    public function exhibition(): BelongsTo
    {
        return $this->belongsTo(Exhibition::class);
    }
}
