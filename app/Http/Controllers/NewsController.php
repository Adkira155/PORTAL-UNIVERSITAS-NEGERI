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

    public function show(News $news): View
    {
        abort_unless($news->is_published, 404);

        return view('pages.news.show', [
            'news' => $news,
        ]);
    }
}
