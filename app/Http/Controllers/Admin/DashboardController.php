<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Berita', 'value' => News::count(), 'icon' => 'newspaper'],
                ['label' => 'Pengumuman', 'value' => Announcement::count(), 'icon' => 'campaign'],
                ['label' => 'Kegiatan Kalender', 'value' => AcademicEvent::count(), 'icon' => 'calendar_month'],
            ],
        ]);
    }
}
