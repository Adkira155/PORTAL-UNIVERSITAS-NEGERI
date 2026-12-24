<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', [
            'items' => Facility::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['name'], Facility::class);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'facilities');
        }

        Facility::create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'item' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['name'], Facility::class, $facility->getKey());
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $oldImage = $facility->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'facilities');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($facility->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $facility->update($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        ImageStorage::delete($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}
