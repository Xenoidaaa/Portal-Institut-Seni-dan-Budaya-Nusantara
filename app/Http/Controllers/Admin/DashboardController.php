<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ExhibitionStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\News;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik dan data terbaru panel admin.
     */
    public function index(): View
    {
        $artworksCount = Artwork::query()->count();
        $exhibitionsCount = Exhibition::query()->count();
        $ongoingExhibitionsCount = Exhibition::query()
            ->where('status', ExhibitionStatus::SedangBerlangsung->value)
            ->count();
        $newsCount = News::query()->count();
        $announcementsCount = Announcement::query()->count();

        $latestArtworks = Artwork::query()
            ->with(['exhibition:id,title,slug'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $latestExhibitions = Exhibition::query()
            ->withCount('artworks')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'artworksCount' => $artworksCount,
            'exhibitionsCount' => $exhibitionsCount,
            'ongoingExhibitionsCount' => $ongoingExhibitionsCount,
            'newsCount' => $newsCount,
            'announcementsCount' => $announcementsCount,
            'latestArtworks' => $latestArtworks,
            'latestExhibitions' => $latestExhibitions,
        ]);
    }
}
