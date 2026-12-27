<?php

namespace App\Http\Controllers;

use App\Enums\ExhibitionStatus;
use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan beranda portal publik.
     */
    public function index(): View
    {
        $featuredArtworks = Artwork::query()
            ->with(['exhibition:id,title,slug'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->orderByDesc('year')
            ->orderBy('title')
            ->limit(6)
            ->get();

        if ($featuredArtworks->isEmpty()) {
            $featuredArtworks = Artwork::query()
                ->with(['exhibition:id,title,slug'])
                ->where('status', 'published')
                ->orderByDesc('year')
                ->orderBy('title')
                ->limit(6)
                ->get();
        }

        $exhibitionsQuery = Exhibition::query()
            ->withCount(['artworks' => fn ($query) => $query->where('status', 'published')])
            ->orderByRaw(
                'CASE WHEN status = ? THEN 0 WHEN status = ? THEN 1 ELSE 2 END',
                [ExhibitionStatus::SedangBerlangsung->value, ExhibitionStatus::AkanDatang->value],
            );

        $homeExhibitions = (clone $exhibitionsQuery)
            ->whereIn('status', [
                ExhibitionStatus::SedangBerlangsung->value,
                ExhibitionStatus::AkanDatang->value,
            ])
            ->orderBy('start_date')
            ->limit(2)
            ->get();

        if ($homeExhibitions->isEmpty()) {
            $homeExhibitions = $exhibitionsQuery
                ->orderByDesc('end_date')
                ->limit(2)
                ->get();
        }

        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $latestNews = News::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get();

        $announcements = Announcement::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('home', [
            'featuredArtworks' => $featuredArtworks,
            'heroExhibition' => $homeExhibitions->first(),
            'homeExhibitions' => $homeExhibitions,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'latestNews' => $latestNews,
            'announcements' => $announcements,
        ]);
    }
}
