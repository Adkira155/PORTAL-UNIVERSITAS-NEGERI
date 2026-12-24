<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Support\DummyData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (DummyData::news() as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'author' => $item['author'],
                    'excerpt' => $item['excerpt'],
                    'content' => implode("\n\n", $item['content']),
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'published_at' => $item['published_at'],
                    'is_published' => true,
                ]
            );
        }

        foreach (DummyData::announcements() as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'content' => implode("\n\n", $item['content']),
                    'image' => null,
                    'published_at' => $item['published_at'],
                    'is_published' => true,
                ]
            );
        }

        $programs = [
            [
                'name' => 'Informatika',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Komputer',
                'description' => 'Program studi yang mempelajari rekayasa perangkat lunak, kecerdasan artifisial, jaringan, dan keamanan siber.',
                'image' => 'https://picsum.photos/seed/kampus-prodi-1/900/560',
            ],
            [
                'name' => 'Sistem Informasi',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Komputer',
                'description' => 'Program studi yang memadukan teknologi informasi dengan proses bisnis dan tata kelola organisasi.',
                'image' => 'https://picsum.photos/seed/kampus-prodi-2/900/560',
            ],
            [
                'name' => 'Teknik Sipil',
                'degree' => 'S1',
                'faculty' => 'Fakultas Teknik',
                'description' => 'Program studi yang berfokus pada perencanaan, pembangunan, dan pemeliharaan infrastruktur.',
                'image' => 'https://picsum.photos/seed/kampus-prodi-3/900/560',
            ],
            [
                'name' => 'Manajemen',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ekonomi & Bisnis',
                'description' => 'Program studi yang membekali mahasiswa dengan kemampuan mengelola organisasi dan pengambilan keputusan bisnis.',
                'image' => 'https://picsum.photos/seed/kampus-prodi-4/900/560',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'faculty' => $program['faculty'],
                    'description' => $program['description'],
                    'image' => $program['image'],
                    'is_published' => true,
                ]
            );
        }

        foreach (DummyData::facilities() as $item) {
            Facility::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'icon' => $item['icon'],
                    'description' => $item['description'],
                    'image' => null,
                    'is_published' => true,
                ]
            );
        }

        $pages = [
            [
                'title' => 'Tentang Kampus',
                'slug' => 'tentang-kampus',
                'body' => "Universitas Negeri adalah perguruan tinggi negeri yang berkomitmen menyelenggarakan pendidikan bermutu, penelitian inovatif, dan pengabdian kepada masyarakat.\n\nKampus terus mengembangkan layanan digital untuk mendukung kegiatan akademik dan administrasi mahasiswa.",
            ],
            [
                'title' => 'Visi dan Misi',
                'slug' => 'visi-dan-misi',
                'body' => "Visi: Menjadi perguruan tinggi unggul yang berdaya saing nasional dan internasional.\n\nMisi: Menyelenggarakan pendidikan berkualitas, mengembangkan riset terapan, serta memperkuat pengabdian masyarakat yang berkelanjutan.",
            ],
            [
                'title' => 'Manajemen dan Tata Kelola',
                'slug' => 'manajemen-dan-tata-kelola',
                'body' => "Tata kelola kampus dilaksanakan secara transparan, akuntabel, dan partisipatif dengan dukungan sistem informasi terintegrasi pada seluruh unit kerja.",
            ],
        ];

        foreach ($pages as $item) {
            Page::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'image' => null,
                    'is_published' => true,
                ]
            );
        }
    }
}
