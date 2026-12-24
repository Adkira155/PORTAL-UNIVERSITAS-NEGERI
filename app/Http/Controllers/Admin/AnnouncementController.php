<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'items' => Announcement::query()->latest('published_at')->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], Announcement::class);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? null;

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'announcements');
        }

        Announcement::create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', [
            'item' => $announcement,
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], Announcement::class, $announcement->getKey());
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? null;

        if ($request->hasFile('image')) {
            $oldImage = $announcement->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'announcements');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($announcement->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $announcement->update($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        ImageStorage::delete($announcement->image);
        $announcement->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
