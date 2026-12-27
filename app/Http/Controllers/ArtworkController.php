<?php

namespace App\Http\Controllers;

use App\Enums\ArtworkCategory;
use App\Models\Artwork;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    /**
     * Menampilkan daftar galeri karya dengan pencarian dan filter kategori/tahun.
     */
    public function index(Request $request): View
    {
        $query = $request->query();

        $search = is_string($query['q'] ?? null)
            ? trim(mb_substr($query['q'], 0, 100))
            : '';

        $categories = ArtworkCategory::options();
        $category = is_string($query['category'] ?? null) && array_key_exists($query['category'], $categories)
            ? $query['category']
            : null;

        $yearInput = $query['year'] ?? null;
        $year = is_scalar($yearInput) && preg_match('/^\d{4}$/', (string) $yearInput) === 1
            ? (int) $yearInput
            : null;

        if ($year !== null && ($year < 1900 || $year > 2100)) {
            $year = null;
        }

        $artworks = Artwork::query()
            ->with(['exhibition:id,title,slug'])
            ->where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('artist_name', 'like', '%'.$search.'%');
                });
            })
            ->when($category !== null, fn ($query) => $query->where('category', $category))
            ->when($year !== null, fn ($query) => $query->where('year', $year))
            ->orderByDesc('year')
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        $years = Artwork::query()
            ->where('status', 'published')
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('artworks.index', [
            'artworks' => $artworks,
            'categories' => $categories,
            'years' => $years,
            'search' => $search,
            'activeCategory' => $category,
            'activeYear' => $year,
        ]);
    }

    /**
     * Menampilkan detail karya beserta metadata kuratorial dan karya terkait.
     */
    public function show(Artwork $artwork): View
    {
        abort_unless($artwork->status === 'published', 404);

        $artwork->load(['exhibition:id,title,slug,status']);

        $categoryValue = $artwork->category?->value;

        $relatedArtworks = Artwork::query()
            ->with(['exhibition:id,title,slug'])
            ->where('status', 'published')
            ->whereKeyNot($artwork->getKey())
            ->when($categoryValue !== null, fn ($query) => $query->where('category', $categoryValue))
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->limit(3)
            ->get();

        if ($relatedArtworks->count() < 3) {
            $moreArtworks = Artwork::query()
                ->with(['exhibition:id,title,slug'])
                ->where('status', 'published')
                ->whereKeyNot($artwork->getKey())
                ->whereKeyNot($relatedArtworks->modelKeys())
                ->orderByDesc('is_featured')
                ->orderByDesc('year')
                ->limit(3 - $relatedArtworks->count())
                ->get();

            $relatedArtworks = $relatedArtworks->concat($moreArtworks);
        }

        return view('artworks.show', [
            'artwork' => $artwork,
            'relatedArtworks' => $relatedArtworks,
        ]);
    }
}
