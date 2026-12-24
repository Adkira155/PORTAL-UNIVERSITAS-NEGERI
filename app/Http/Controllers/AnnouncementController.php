<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('pages.announcements.index', [
            'announcements' => DummyData::announcements(),
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = collect(DummyData::announcements())->firstWhere('slug', $slug);

        abort_if($announcement === null, 404);

        return view('pages.announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
