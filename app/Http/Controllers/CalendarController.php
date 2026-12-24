<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $years = AcademicEvent::query()
            ->published()
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $semesters = AcademicEvent::SEMESTERS;

        $year = (string) $request->query('academic_year', $years->first() ?? '');
        if ($year === '' || ! $years->contains($year)) {
            $year = $years->first();
        }

        $semester = strtolower((string) $request->query('semester', 'ganjil'));
        if (! array_key_exists($semester, $semesters)) {
            $semester = 'ganjil';
        }

        $events = AcademicEvent::query()
            ->published()
            ->forAcademicYear($year ?? '')
            ->forSemester($semester)
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.calendar.index', [
            'years' => $years,
            'semesters' => $semesters,
            'year' => $year,
            'semester' => $semester,
            'events' => $events,
        ]);
    }
}
