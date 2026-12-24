<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_yang_membuka_admin_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_login_dengan_kredensial_benar_berhasil(): void
    {
        $user = User::factory()->admin()->create(['password' => 'rahasia123']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_kredensial_salah_gagal(): void
    {
        $user = User::factory()->editor()->create(['password' => 'rahasia123']);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan(): void
    {
        $user = User::factory()->editor()->create(['password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'salah',
            ]);
        }

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        RateLimiter::clear($user->email.'|127.0.0.1');
    }

    public function test_editor_mendapat_403_saat_membuka_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
    }

    public function test_editor_tidak_bisa_membuka_modul_khusus_admin(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/program-studi')->assertForbidden();
        $this->actingAs($editor)->get('/admin/fasilitas')->assertForbidden();
        $this->actingAs($editor)->get('/admin/halaman')->assertForbidden();
    }

    public function test_editor_bisa_membuka_berita_pengumuman_dan_kalender(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();
        $this->actingAs($editor)->get('/admin/kalender-akademik')->assertOk();
    }

    public function test_admin_bisa_membuka_semua_modul(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['/admin', '/admin/berita', '/admin/pengumuman', '/admin/kalender-akademik', '/admin/program-studi', '/admin/fasilitas', '/admin/halaman', '/admin/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }
}
