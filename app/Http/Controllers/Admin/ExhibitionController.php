<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ExhibitionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExhibitionRequest;
use App\Models\Exhibition;
use App\Support\ImageLibrary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    /**
     * Menampilkan daftar pameran dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $query = $request->query();

        $search = is_string($query['q'] ?? null)
            ? trim(mb_substr($query['q'], 0, 100))
            : '';

        $statuses = ExhibitionStatus::options();
        $status = is_string($query['status'] ?? null) && array_key_exists($query['status'], $statuses)
            ? $query['status']
            : null;

        $exhibitions = Exhibition::query()
            ->withCount('artworks')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.exhibitions.index', [
            'exhibitions' => $exhibitions,
            'statuses' => $statuses,
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Menampilkan formulir tambah pameran.
     */
    public function create(): View
    {
        $exhibition = new Exhibition([
            'status' => ExhibitionStatus::AkanDatang->value,
            'is_featured' => false,
        ]);

        return view('admin.exhibitions.create', [
            'exhibition' => $exhibition,
            'statuses' => ExhibitionStatus::options(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Menyimpan pameran baru.
     */
    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $exhibition = Exhibition::create($request->validated());

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran "'.$exhibition->title.'" berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah pameran.
     */
    public function edit(Exhibition $exhibition): View
    {
        return view('admin.exhibitions.edit', [
            'exhibition' => $exhibition,
            'statuses' => ExhibitionStatus::options(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Memperbarui data pameran.
     */
    public function update(ExhibitionRequest $request, Exhibition $exhibition): RedirectResponse
    {
        $exhibition->update($request->validated());

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran "'.$exhibition->title.'" berhasil diperbarui.');
    }

    /**
     * Menghapus pameran; karya terkait dilepas otomatis oleh nullOnDelete di database.
     */
    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        $title = $exhibition->title;
        $exhibition->delete();

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran "'.$title.'" berhasil dihapus. Karya terkait tetap tersimpan.');
    }
}
