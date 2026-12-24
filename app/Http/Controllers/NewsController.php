<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $all = DummyData::news();
        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));
        $items = array_slice($all, ($page - 1) * $perPage, $perPage);

        $news = new LengthAwarePaginator($items, count($all), $perPage, $page, [
            'path' => route('berita.index'),
            'query' => $request->query(),
        ]);

        return view('pages.news.index', [
            'news' => $news,
        ]);
    }

    public function show(string $slug): View
    {
        $news = collect(DummyData::news())->firstWhere('slug', $slug);

        abort_if($news === null, 404);

        return view('pages.news.show', [
            'news' => $news,
        ]);
    }
}
