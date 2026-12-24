<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'items' => Page::query()->orderBy('title')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create');
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], Page::class);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'pages');
        }

        Page::create($data);

        return redirect()
            ->route('admin.halaman.index')
            ->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'item' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], Page::class, $page->getKey());
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $oldImage = $page->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'pages');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($page->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $page->update($data);

        return redirect()
            ->route('admin.halaman.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        ImageStorage::delete($page->image);
        $page->delete();

        return redirect()
            ->route('admin.halaman.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }
}
