<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dapat_membuka_beranda_dan_kalender(): void
    {
        News::factory()->create(['title' => 'Berita Publik']);
        Announcement::factory()->create(['title' => 'Pengumuman Publik']);
        StudyProgram::factory()->create(['name' => 'Informatika']);
        Facility::factory()->create(['name' => 'Perpustakaan Pusat']);
        AcademicEvent::factory()->create([
            'title' => 'Kegiatan KRS Ganjil',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'start_date' => '2026-08-03',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Publik')
            ->assertSee('Pengumuman Publik')
            ->assertSee('Informatika')
            ->assertSee('Perpustakaan Pusat');

        $this->get('/kalender-akademik')
            ->assertOk()
            ->assertSee('Kegiatan KRS Ganjil');
    }
}