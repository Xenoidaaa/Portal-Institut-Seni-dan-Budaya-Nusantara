<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Facility;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Menampilkan halaman profil institusi.
     */
    public function profile(): View
    {
        return view('pages.profile', [
            'studyProgramCount' => StudyProgram::query()->count(),
            'artworkCount' => Artwork::query()->where('status', 'published')->count(),
            'facilityCount' => Facility::query()->count(),
        ]);
    }

    /**
     * Menampilkan daftar program studi.
     */
    public function studyPrograms(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('pages.study-programs', [
            'studyPrograms' => $studyPrograms,
        ]);
    }

    /**
     * Menampilkan daftar fasilitas kampus.
     */
    public function facilities(): View
    {
        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('pages.facilities', [
            'facilities' => $facilities,
        ]);
    }
}
