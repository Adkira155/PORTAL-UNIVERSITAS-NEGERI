<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'news' => News::published()->latest('published_at')->latest('id')->take(3)->get(),
            'announcements' => Announcement::published()->latest('published_at')->latest('id')->take(4)->get(),
            'studyPrograms' => StudyProgram::published()->orderBy('name')->take(8)->get(),
            'facilities' => Facility::published()->orderBy('name')->take(8)->get(),
        ]);
    }
}
