<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    /**
     * Menampilkan daftar pengumuman resmi.
     */
    public function index(): View
    {
        $announcements = Announcement::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(8);

        return view('announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    /**
     * Menampilkan detail pengumuman.
     */
    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === 'published', 404);

        $relatedAnnouncements = Announcement::query()
            ->where('status', 'published')
            ->whereKeyNot($announcement->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('announcements.show', [
            'announcement' => $announcement,
            'relatedAnnouncements' => $relatedAnnouncements,
        ]);
    }
}
