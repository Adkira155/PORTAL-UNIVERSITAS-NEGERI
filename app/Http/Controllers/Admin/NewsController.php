<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'items' => News::query()->latest('published_at')->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], News::class);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? null;

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'news');
        }

        News::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'item' => $news,
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], News::class, $news->getKey());
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? null;

        if ($request->hasFile('image')) {
            $oldImage = $news->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'news');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($news->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $news->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        ImageStorage::delete($news->image);
        $news->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
