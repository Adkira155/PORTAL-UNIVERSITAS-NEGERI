<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicEventRequest;
use App\Models\AcademicEvent;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AcademicEventController extends Controller
{
    public function index(): View
    {
        return view('admin.academic-events.index', [
            'items' => AcademicEvent::query()
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.academic-events.create');
    }

    public function store(AcademicEventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], AcademicEvent::class);
        $data['is_published'] = $request->boolean('is_published');
        $data['end_date'] = $data['end_date'] ?? null;

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'academic-events');
        }

        AcademicEvent::create($data);

        return redirect()
            ->route('admin.kalender-akademik.index')
            ->with('success', 'Kegiatan kalender akademik berhasil ditambahkan.');
    }

    public function edit(AcademicEvent $academicEvent): View
    {
        return view('admin.academic-events.edit', [
            'item' => $academicEvent,
        ]);
    }

    public function update(AcademicEventRequest $request, AcademicEvent $academicEvent): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['title'], AcademicEvent::class, $academicEvent->getKey());
        $data['is_published'] = $request->boolean('is_published');
        $data['end_date'] = $data['end_date'] ?? null;

        if ($request->hasFile('image')) {
            $oldImage = $academicEvent->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'academic-events');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($academicEvent->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $academicEvent->update($data);

        return redirect()
            ->route('admin.kalender-akademik.index')
            ->with('success', 'Kegiatan kalender akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        ImageStorage::delete($academicEvent->image);
        $academicEvent->delete();

        return redirect()
            ->route('admin.kalender-akademik.index')
            ->with('success', 'Kegiatan kalender akademik berhasil dihapus.');
    }
}
