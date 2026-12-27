<?php

namespace App\Http\Controllers;

use App\Enums\ExhibitionStatus;
use App\Models\Exhibition;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    /**
     * Menampilkan agenda pameran dengan pencarian dan filter status.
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
            ->withCount(['artworks' => fn ($query) => $query->where('status', 'published')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%')
                        ->orWhere('curator', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->orderByRaw(
                'CASE WHEN status = ? THEN 0 WHEN status = ? THEN 1 ELSE 2 END',
                [ExhibitionStatus::SedangBerlangsung->value, ExhibitionStatus::AkanDatang->value],
            )
            ->orderBy('start_date')
            ->paginate(6)
            ->withQueryString();

        return view('exhibitions.index', [
            'exhibitions' => $exhibitions,
            'statuses' => $statuses,
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Menampilkan detail pameran beserta karya yang dipamerkan.
     */
    public function show(Exhibition $exhibition): View
    {
        $exhibition->load([
            'artworks' => fn ($query) => $query
                ->where('status', 'published')
                ->orderByDesc('is_featured')
                ->orderBy('title'),
        ]);

        return view('exhibitions.show', [
            'exhibition' => $exhibition,
            'artworks' => $exhibition->artworks,
        ]);
    }
}
