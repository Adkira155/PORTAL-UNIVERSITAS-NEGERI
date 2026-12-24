<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.study-programs.index', [
            'items' => StudyProgram::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['name'], StudyProgram::class);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'study-programs');
        }

        StudyProgram::create($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'item' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['slug'] = SlugGenerator::unique($data['name'], StudyProgram::class, $studyProgram->getKey());
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $oldImage = $studyProgram->image;
            $data['image'] = ImageStorage::store($request->file('image'), 'study-programs');
            ImageStorage::delete($oldImage);
        } elseif ($request->boolean('remove_image')) {
            ImageStorage::delete($studyProgram->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        ImageStorage::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
