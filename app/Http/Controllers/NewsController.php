<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $news = News::published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        return view('pages.news.index', [
            'news' => $news,
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();

        return view('pages.news.show', [
            'news' => $news,
        ]);
    }
}
