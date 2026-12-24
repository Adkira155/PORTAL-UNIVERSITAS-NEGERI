<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'news' => array_slice(DummyData::news(), 0, 3),
            'announcements' => array_slice(DummyData::announcements(), 0, 4),
            'faculties' => DummyData::faculties(),
            'facilities' => DummyData::facilities(),
        ]);
    }
}
