<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArtworkCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Support\ImageLibrary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    /**
     * Menampilkan daftar karya dengan pencarian dan filter kategori/tahun.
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
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('artist_name', 'like', '%'.$search.'%');
                });
            })
            ->when($category !== null, fn ($query) => $query->where('category', $category))
            ->when($year !== null, fn ($query) => $query->where('year', $year))
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $years = Artwork::query()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('admin.artworks.index', [
            'artworks' => $artworks,
            'categories' => $categories,
            'years' => $years,
            'search' => $search,
            'activeCategory' => $category,
            'activeYear' => $year,
        ]);
    }

    /**
     * Menampilkan formulir tambah karya.
     */
    public function create(): View
    {
        $artwork = new Artwork([
            'status' => 'published',
            'is_featured' => false,
            'year' => now()->year,
        ]);

        return view('admin.artworks.create', [
            'artwork' => $artwork,
            'categories' => ArtworkCategory::options(),
            'exhibitions' => $this->exhibitionOptions(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Menyimpan karya baru.
     */
    public function store(ArtworkRequest $request): RedirectResponse
    {
        $artwork = Artwork::create($request->validated());

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya "'.$artwork->title.'" berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah karya.
     */
    public function edit(Artwork $artwork): View
    {
        return view('admin.artworks.edit', [
            'artwork' => $artwork,
            'categories' => ArtworkCategory::options(),
            'exhibitions' => $this->exhibitionOptions(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Memperbarui data karya.
     */
    public function update(ArtworkRequest $request, Artwork $artwork): RedirectResponse
    {
        $artwork->update($request->validated());

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya "'.$artwork->title.'" berhasil diperbarui.');
    }

    /**
     * Menghapus data karya.
     */
    public function destroy(Artwork $artwork): RedirectResponse
    {
        $title = $artwork->title;
        $artwork->delete();

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya "'.$title.'" berhasil dihapus.');
    }

    /**
     * Pilihan pameran untuk dropdown relasi opsional.
     */
    private function exhibitionOptions()
    {
        return Exhibition::query()
            ->orderByDesc('start_date')
            ->orderBy('title')
            ->get(['id', 'title']);
    }
}
