<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $years = DummyData::academicYears();
        $semesters = DummyData::semesters();

        $year = (string) $request->query('tahun', '2026/2027');
        if (! array_key_exists($year, $years)) {
            $year = '2026/2027';
        }

        $semester = strtolower((string) $request->query('semester', 'ganjil'));
        if (! array_key_exists($semester, $semesters)) {
            $semester = 'ganjil';
        }

        $events = collect(DummyData::events())
            ->filter(fn (array $event) => $event['academic_year'] === $year
                && strtolower($event['semester']) === $semester)
            ->sortBy(fn (array $event) => $event['start_date']->timestamp)
            ->values()
            ->all();

        return view('pages.calendar.index', [
            'years' => $years,
            'semesters' => $semesters,
            'year' => $year,
            'semester' => $semester,
            'events' => $events,
        ]);
    }
}
