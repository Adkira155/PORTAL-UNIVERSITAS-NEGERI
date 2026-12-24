<?php

namespace Database\Seeders;

use App\Models\AcademicEvent;
use App\Support\DummyData;
use Illuminate\Database\Seeder;

class AcademicEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (DummyData::events() as $event) {
            AcademicEvent::updateOrCreate(
                ['slug' => $event['id']],
                [
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'location' => $event['location'],
                    'image' => null,
                    'academic_year' => $event['academic_year'],
                    'semester' => strtolower($event['semester']),
                    'category' => $event['category'],
                    'start_date' => $event['start_date']->toDateString(),
                    'end_date' => $event['end_date']?->toDateString(),
                    'is_published' => true,
                ]
            );
        }
    }
}
