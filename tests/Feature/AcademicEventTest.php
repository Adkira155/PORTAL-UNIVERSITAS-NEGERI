<?php

namespace Tests\Feature;

use App\Models\AcademicEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_kalender_default_memakai_tahun_terbaru_semester_ganjil_dan_hanya_terbit(): void
    {
        AcademicEvent::factory()->create([
            'title' => 'Kegiatan Terbaru Ganjil',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'start_date' => '2026-09-01',
            'is_published' => true,
        ]);

        AcademicEvent::factory()->create([
            'title' => 'Kegiatan Lama Ganjil',
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'start_date' => '2025-09-01',
            'is_published' => true,
        ]);

        AcademicEvent::factory()->create([
            'title' => 'Kegiatan Genap Terbaru',
            'academic_year' => '2026/2027',
            'semester' => 'genap',
            'start_date' => '2027-02-01',
            'is_published' => true,
        ]);

        AcademicEvent::factory()->unpublished()->create([
            'title' => 'Kegiatan Draf',
            'academic_year' => '2026/2027',
            'semester' => 'ganjil',
            'start_date' => '2026-08-01',
        ]);

        $this->get(route('kalender-akademik'))
            ->assertOk()
            ->assertSee('Kegiatan Terbaru Ganjil')
            ->assertDontSee('Kegiatan Lama Ganjil')
            ->assertDontSee('Kegiatan Genap Terbaru')
            ->assertDontSee('Kegiatan Draf')
            ->assertSee('2026/2027');
    }

    public function test_filter_tahun_dan_semester_serta_paginasi_mempertahankan_query(): void
    {
        foreach (range(1, 11) as $i) {
            AcademicEvent::factory()->create([
                'title' => 'Kegiatan Genap '.$i,
                'academic_year' => '2025/2026',
                'semester' => 'genap',
                'start_date' => sprintf('2026-02-%02d', $i),
                'is_published' => true,
            ]);
        }

        AcademicEvent::factory()->create([
            'title' => 'Kegiatan Ganjil Lain',
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'start_date' => '2025-09-01',
            'is_published' => true,
        ]);

        AcademicEvent::factory()->unpublished()->create([
            'title' => 'Kegiatan Genap Draf',
            'academic_year' => '2025/2026',
            'semester' => 'genap',
            'start_date' => '2026-02-20',
        ]);

        $response = $this->get(route('kalender-akademik', [
            'academic_year' => '2025/2026',
            'semester' => 'genap',
        ]));

        $response->assertOk()
            ->assertSee('Kegiatan Genap 1')
            ->assertDontSee('Kegiatan Ganjil Lain')
            ->assertDontSee('Kegiatan Genap Draf')
            ->assertSee('?academic_year=2025%2F2026&amp;semester=genap&amp;page=2', false);
    }

    public function test_admin_dan_editor_dapat_crud_kegiatan_kalender(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.kalender-akademik.store'), [
                'title' => 'Wisuda Semester Genap',
                'description' => 'Upacara wisuda.',
                'location' => 'Auditorium Kampus',
                'academic_year' => '2026/2027',
                'semester' => 'genap',
                'category' => 'lainnya',
                'start_date' => '2027-06-26',
                'end_date' => '2027-06-26',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.kalender-akademik.index'))
            ->assertSessionHasNoErrors();

        $event = AcademicEvent::firstOrFail();

        $this->actingAs($editor)
            ->put(route('admin.kalender-akademik.update', $event), [
                'title' => 'Wisuda Diperbarui',
                'academic_year' => '2026/2027',
                'semester' => 'genap',
                'category' => 'lainnya',
                'start_date' => '2027-06-26',
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.kalender-akademik.index'));

        $event->refresh();
        $this->assertSame('Wisuda Diperbarui', $event->title);
        $this->assertFalse($event->is_published);

        $this->actingAs($editor)
            ->delete(route('admin.kalender-akademik.destroy', $event))
            ->assertRedirect(route('admin.kalender-akademik.index'));

        $this->assertDatabaseMissing('academic_events', ['id' => $event->id]);
    }

    public function test_validasi_kegiatan_kalender(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.kalender-akademik.create'))
            ->post(route('admin.kalender-akademik.store'), [
                'title' => '',
                'academic_year' => '2026/2028',
                'semester' => 'tiga',
                'category' => 'ujian',
                'start_date' => '2026-09-10',
                'end_date' => '2026-09-01',
            ])
            ->assertRedirect(route('admin.kalender-akademik.create'))
            ->assertSessionHasErrors(['title', 'academic_year', 'semester', 'category', 'end_date']);
    }
public function test_admin_dapat_membuat_kegiatan_kalender_valid(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.kalender-akademik.store'), [
                'title' => 'Wisuda Semester Genap',
                'description' => 'Upacara wisuda periode II.',
                'location' => 'Auditorium Kampus',
                'academic_year' => '2026/2027',
                'semester' => 'genap',
                'category' => 'lainnya',
                'start_date' => '2027-06-26',
                'end_date' => '2027-06-26',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.kalender-akademik.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('academic_events', [
            'title' => 'Wisuda Semester Genap',
            'slug' => 'wisuda-semester-genap',
            'academic_year' => '2026/2027',
            'semester' => 'genap',
            'category' => 'lainnya',
            'is_published' => true,
        ]);
    }

    public function test_validasi_menolak_end_date_sebelum_start_date(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.kalender-akademik.create'))
            ->post(route('admin.kalender-akademik.store'), [
                'title' => 'Kegiatan Tanggal Tidak Valid',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'category' => 'krs',
                'start_date' => '2026-09-10',
                'end_date' => '2026-09-01',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.kalender-akademik.create'))
            ->assertSessionHasErrors(['end_date']);

        $this->assertDatabaseCount('academic_events', 0);
    }
}