<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'public']);
        Storage::fake('public');
    }

    public function test_admin_dapat_menambah_berita_dengan_gambar_dan_slug_unik(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Berita Uji Coba',
            'category' => 'Akademik',
            'author' => 'Humas Universitas Negeri',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'image' => UploadedFile::fake()->image('berita.jpg', 1200, 800),
            'image_alt' => 'Gambar berita uji coba',
            'published_at' => '2026-12-24 10:00',
            'is_published' => '1',
        ];

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $payload)
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHasNoErrors();

        $news = News::firstOrFail();

        $this->assertSame('berita-uji-coba', $news->slug);
        $this->assertTrue($news->is_published);
        $this->assertNotNull($news->image);
        Storage::disk('public')->assertExists($news->image);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Uji Coba',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('news', ['slug' => 'berita-uji-coba-2']);
    }

    public function test_mengubah_berita_mengganti_gambar_dan_menghapus_gambar_lama(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'title' => 'Judul Lama',
            'image' => UploadedFile::fake()->image('lama.jpg', 1200, 800),
            'is_published' => '1',
        ]);

        $news = News::firstOrFail();
        $oldImage = $news->image;

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $news), [
                'title' => 'Judul Baru',
                'image' => UploadedFile::fake()->image('baru.jpg', 1200, 800),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHasNoErrors();

        $news->refresh();

        $this->assertSame('judul-baru', $news->slug);
        $this->assertNotSame($oldImage, $news->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($news->image);
    }

    public function test_menghapus_berita_menghapus_gambar_dari_storage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'title' => 'Berita Akan Dihapus',
            'image' => UploadedFile::fake()->image('hapus.jpg', 1200, 800),
            'is_published' => '1',
        ]);

        $news = News::firstOrFail();
        $image = $news->image;

        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $news))
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_validasi_berita_menggunakan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors('title');

        $this->assertSame('Judul wajib diisi.', session('errors')->first('title'));

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => 'Judul dengan gambar salah',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertStringContainsString('gambar', strtolower((string) session('errors')->first('image')));

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => 'Judul dengan gambar terlalu besar',
                'image' => UploadedFile::fake()->image('besar.jpg')->size(3000),
            ])
            ->assertSessionHasErrors('image');

        $this->assertStringContainsString('2 MB', (string) session('errors')->first('image'));
    }

    public function test_admin_dapat_crud_pengumuman(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'title' => 'Pengumuman Uji',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan pengumuman.',
            'content' => 'Isi pengumuman.',
            'image' => UploadedFile::fake()->image('pengumuman.jpg', 1200, 800),
            'published_at' => '2026-12-24 09:00',
            'is_published' => '1',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $announcement = Announcement::firstOrFail();
        $oldImage = $announcement->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.pengumuman.edit', $announcement))->assertOk();

        $this->actingAs($admin)->put(route('admin.pengumuman.update', $announcement), [
            'title' => 'Pengumuman Diperbarui',
            'image' => UploadedFile::fake()->image('pengumuman-baru.jpg', 1200, 800),
            'is_published' => '0',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $announcement->refresh();
        $newImage = $announcement->image;

        $this->assertSame('pengumuman-diperbarui', $announcement->slug);
        $this->assertFalse($announcement->is_published);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_dapat_crud_program_studi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.program-studi.store'), [
            'name' => 'Teknik Komputer',
            'degree' => 'S1',
            'faculty' => 'Fakultas Ilmu Komputer',
            'description' => 'Deskripsi program studi.',
            'image' => UploadedFile::fake()->image('prodi.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.program-studi.index'));

        $program = StudyProgram::firstOrFail();
        $oldImage = $program->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.program-studi.edit', $program))->assertOk();

        $this->actingAs($admin)->put(route('admin.program-studi.update', $program), [
            'name' => 'Teknik Komputer Baru',
            'image' => UploadedFile::fake()->image('prodi-baru.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.program-studi.index'));

        $program->refresh();
        $newImage = $program->image;

        $this->assertSame('teknik-komputer-baru', $program->slug);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_dapat_crud_fasilitas(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), [
            'name' => 'Gedung Serbaguna',
            'icon' => 'apartment',
            'description' => 'Deskripsi fasilitas.',
            'image' => UploadedFile::fake()->image('fasilitas.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.fasilitas.index'));

        $facility = Facility::firstOrFail();
        $oldImage = $facility->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.fasilitas.edit', $facility))->assertOk();

        $this->actingAs($admin)->put(route('admin.fasilitas.update', $facility), [
            'name' => 'Gedung Serbaguna Baru',
            'image' => UploadedFile::fake()->image('fasilitas-baru.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.fasilitas.index'));

        $facility->refresh();
        $newImage = $facility->image;

        $this->assertSame('gedung-serbaguna-baru', $facility->slug);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)->delete(route('admin.fasilitas.destroy', $facility))
            ->assertRedirect(route('admin.fasilitas.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_dapat_crud_halaman(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.halaman.store'), [
            'title' => 'Halaman Uji',
            'body' => 'Isi halaman statis.',
            'image' => UploadedFile::fake()->image('halaman.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.halaman.index'));

        $page = Page::firstOrFail();
        $oldImage = $page->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.halaman.edit', $page))->assertOk();

        $this->actingAs($admin)->put(route('admin.halaman.update', $page), [
            'title' => 'Halaman Uji Baru',
            'image' => UploadedFile::fake()->image('halaman-baru.jpg', 1200, 800),
            'is_published' => '1',
        ])->assertRedirect(route('admin.halaman.index'));

        $page->refresh();
        $newImage = $page->image;

        $this->assertSame('halaman-uji-baru', $page->slug);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)->delete(route('admin.halaman.destroy', $page))
            ->assertRedirect(route('admin.halaman.index'));

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_dapat_mengelola_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@example.test',
            'role' => 'editor',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'editor.baru@example.test')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@example.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@example.test',
            'role' => 'admin',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertTrue(password_verify('passwordbaru', $user->fresh()->password));

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_validasi_pengguna_menggunakan_bahasa_indonesia(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'bukan-email',
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
            ])
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $errors = session('errors');
        $this->assertSame('Nama wajib diisi.', $errors->first('name'));
        $this->assertSame('Email harus berupa alamat email yang valid.', $errors->first('email'));
        $this->assertStringContainsString('tidak valid', $errors->first('role'));
        $this->assertStringContainsString('minimal 8 karakter', $errors->first('password'));
    }

    public function test_index_modul_admin_berpaginasi_sepuluh_data(): void
    {
        $admin = User::factory()->admin()->create();

        News::factory()->count(11)->create();
        Announcement::factory()->count(11)->create();
        StudyProgram::factory()->count(11)->create();
        Facility::factory()->count(11)->create();
        Page::factory()->count(11)->create();
        User::factory()->count(10)->create();

        $modules = [
            'admin.berita.index',
            'admin.pengumuman.index',
            'admin.program-studi.index',
            'admin.fasilitas.index',
            'admin.halaman.index',
            'admin.users.index',
        ];

        foreach ($modules as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertViewHas('items', function ($items): bool {
                    return $items->perPage() === 10
                        && $items->count() === 10
                        && $items->total() === 11;
                });
        }
    }

    public function test_editor_dapat_crud_berita_tetapi_tidak_dapat_modul_admin_lain(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.create'))->assertOk();

        foreach ([
            route('admin.users.index'),
            route('admin.program-studi.index'),
            route('admin.fasilitas.index'),
            route('admin.halaman.index'),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_gambar_tampil_di_halaman_publik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'title' => 'Berita Bergambar Publik',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi berita.',
            'image' => UploadedFile::fake()->image('berita.jpg', 1200, 800),
            'published_at' => '2026-12-24 10:00',
            'is_published' => '1',
        ]);

        $news = News::firstOrFail();

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'title' => 'Pengumuman Bergambar Publik',
            'content' => 'Isi pengumuman.',
            'image' => UploadedFile::fake()->image('pengumuman.jpg', 1200, 800),
            'published_at' => '2026-12-24 10:00',
            'is_published' => '1',
        ]);

        $announcement = Announcement::firstOrFail();

        $this->actingAs($admin)->post(route('admin.program-studi.store'), [
            'name' => 'Prodi Bergambar',
            'image' => UploadedFile::fake()->image('prodi.jpg', 1200, 800),
            'is_published' => '1',
        ]);

        $program = StudyProgram::firstOrFail();

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), [
            'name' => 'Fasilitas Bergambar',
            'image' => UploadedFile::fake()->image('fasilitas.jpg', 1200, 800),
            'is_published' => '1',
        ]);

        $facility = Facility::firstOrFail();

        $this->actingAs($admin)->post(route('admin.halaman.store'), [
            'title' => 'Halaman Bergambar',
            'body' => 'Isi halaman.',
            'image' => UploadedFile::fake()->image('halaman.jpg', 1200, 800),
            'is_published' => '1',
        ]);

        $page = Page::firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($news->image_url)
            ->assertSee($program->image_url)
            ->assertSee($facility->image_url);

        $this->get(route('berita.show', $news->slug))
            ->assertOk()
            ->assertSee($news->image_url);

        $this->get(route('pengumuman.show', $announcement->slug))
            ->assertOk()
            ->assertSee($announcement->image_url);

        $this->get(route('halaman.show', $page->slug))
            ->assertOk()
            ->assertSee($page->image_url);
    }
}
