<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    /**
     * Menampilkan indeks berita kampus.
     */
    public function index(): View
    {
        $news = News::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('news.index', [
            'newsItems' => $news,
        ]);
    }

    /**
     * Menampilkan detail berita.
     */
    public function show(News $news): View
    {
        abort_unless($news->status === 'published', 404);

        $relatedNews = News::query()
            ->where('status', 'published')
            ->whereKeyNot($news->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
