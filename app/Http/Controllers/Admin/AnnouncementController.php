<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Menampilkan daftar pengumuman dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $query = $request->query();

        $search = is_string($query['q'] ?? null)
            ? trim(mb_substr($query['q'], 0, 100))
            : '';

        $statuses = $this->statusOptions();
        $status = is_string($query['status'] ?? null) && array_key_exists($query['status'], $statuses)
            ? $query['status']
            : null;

        $announcements = Announcement::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('category', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'statuses' => $statuses,
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Menampilkan formulir tambah pengumuman.
     */
    public function create(): View
    {
        $announcement = new Announcement([
            'status' => 'published',
            'published_at' => now()->toDateString(),
        ]);

        return view('admin.announcements.create', [
            'announcement' => $announcement,
            'statuses' => $this->statusOptions(),
        ]);
    }

    /**
     * Menyimpan pengumuman baru.
     */
    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $announcement = Announcement::create($request->validated());

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah pengumuman.
     */
    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'statuses' => $this->statusOptions(),
        ]);
    }

    /**
     * Memperbarui data pengumuman.
     */
    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil diperbarui.');
    }

    /**
     * Menghapus data pengumuman.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman "'.$title.'" berhasil dihapus.');
    }

    /**
     * Pilihan status publikasi pengumuman.
     *
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            'published' => 'Terbit',
            'draft' => 'Draf',
        ];
    }
}
