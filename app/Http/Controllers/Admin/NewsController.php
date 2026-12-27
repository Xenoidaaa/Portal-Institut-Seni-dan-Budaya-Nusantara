<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\ImageLibrary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Menampilkan daftar berita dengan pencarian dan filter status.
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

        $newsItems = News::query()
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

        return view('admin.news.index', [
            'newsItems' => $newsItems,
            'statuses' => $statuses,
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Menampilkan formulir tambah berita.
     */
    public function create(): View
    {
        $news = new News([
            'status' => 'published',
            'published_at' => now()->toDateString(),
        ]);

        return view('admin.news.create', [
            'news' => $news,
            'statuses' => $this->statusOptions(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Menyimpan berita baru.
     */
    public function store(NewsRequest $request): RedirectResponse
    {
        $news = News::create($request->validated());

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$news->title.'" berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah berita.
     */
    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
            'statuses' => $this->statusOptions(),
            'images' => ImageLibrary::options(),
        ]);
    }

    /**
     * Memperbarui data berita.
     */
    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $news->update($request->validated());

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$news->title.'" berhasil diperbarui.');
    }

    /**
     * Menghapus data berita.
     */
    public function destroy(News $news): RedirectResponse
    {
        $title = $news->title;
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$title.'" berhasil dihapus.');
    }

    /**
     * Pilihan status publikasi berita.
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
