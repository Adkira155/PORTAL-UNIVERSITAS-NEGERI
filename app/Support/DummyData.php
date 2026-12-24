<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class DummyData
{
    public static function news(): array
    {
        return [
            [
                'slug' => 'universitas-negeri-raih-akreditasi-unggul',
                'title' => 'Universitas Negeri Raih Akreditasi Unggul dari BAN-PT',
                'category' => 'Prestasi',
                'author' => 'Humas Universitas Negeri',
                'published_at' => CarbonImmutable::parse('2026-12-20'),
                'image' => 'https://picsum.photos/seed/kampus-berita-1/900/560',
                'image_alt' => 'Gedung utama kampus Universitas Negeri',
                'excerpt' => 'Capaian akreditasi Unggul menjadi bukti komitmen kampus dalam meningkatkan mutu pendidikan, penelitian, dan pengabdian kepada masyarakat.',
                'content' => [
                    'Universitas Negeri resmi meraih peringkat akreditasi Unggul dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT). Capaian ini merupakan hasil kerja bersama seluruh sivitas akademika dalam menjaga mutu layanan akademik dan tata kelola kampus.',
                    'Proses penilaian mencakup sembilan kriteria, mulai dari visi dan misi, tata kelola, kemahasiswaan, sumber daya manusia, hingga luaran penelitian dan pengabdian masyarakat. Tim asesor memberikan apresiasi atas konsistensi program peningkatan mutu yang dijalankan kampus.',
                    'Rektor Universitas Negeri menyampaikan bahwa akreditasi Unggul bukan akhir dari perjalanan, melainkan titik awal untuk memperkuat reputasi kampus di tingkat nasional dan internasional.',
                ],
            ],
            [
                'slug' => 'tim-riset-kembangkan-panel-surya-transparan',
                'title' => 'Tim Riset Kembangkan Panel Surya Transparan untuk Gedung Kampus',
                'category' => 'Riset',
                'author' => 'Tim Riset Energi Terbarukan',
                'published_at' => CarbonImmutable::parse('2026-12-15'),
                'image' => 'https://picsum.photos/seed/kampus-berita-2/900/560',
                'image_alt' => 'Laboratorium riset energi terbarukan',
                'excerpt' => 'Inovasi panel surya transparan dirancang untuk menghasilkan energi listrik sekaligus menjaga pencahayaan alami ruangan.',
                'content' => [
                    'Tim riset lintas fakultas berhasil mengembangkan prototipe panel surya transparan yang dapat dipasang pada jendela dan atap kaca gedung kampus. Teknologi ini memungkinkan cahaya matahari tetap masuk ke ruangan sambil menghasilkan energi listrik.',
                    'Prototipe telah diuji pada laboratorium terpadu dengan efisiensi konversi yang terus meningkat. Tim berencana melakukan uji coba skala gedung pada semester berikutnya.',
                    'Hasil riset ini diharapkan dapat mendukung target kampus hijau dan mengurangi ketergantungan pada energi listrik konvensional.',
                ],
            ],
            [
                'slug' => 'pembukaan-pendaftaran-mahasiswa-baru-2027',
                'title' => 'Pembukaan Pendaftaran Mahasiswa Baru 2027/2028',
                'category' => 'Akademik',
                'author' => 'Panitia Penerimaan Mahasiswa Baru',
                'published_at' => CarbonImmutable::parse('2026-12-10'),
                'image' => 'https://picsum.photos/seed/kampus-berita-3/900/560',
                'image_alt' => 'Kegiatan orientasi mahasiswa baru',
                'excerpt' => 'Pendaftaran mahasiswa baru gelombang pertama dibuka mulai Januari 2027 melalui portal penerimaan resmi.',
                'content' => [
                    'Pendaftaran mahasiswa baru tahun akademik 2027/2028 gelombang pertama akan dibuka pada awal Januari 2027. Calon mahasiswa dapat mendaftar melalui portal penerimaan resmi kampus.',
                    'Tersedia beberapa jalur masuk, yaitu jalur prestasi akademik, jalur beasiswa, dan jalur reguler. Seluruh proses seleksi dilakukan secara daring dengan verifikasi dokumen di kampus.',
                    'Informasi lengkap mengenai persyaratan, jadwal, dan biaya pendidikan dapat dilihat pada pengumuman resmi yang tersedia di portal kampus.',
                ],
            ],
            [
                'slug' => 'mahasiswa-ilmu-komputer-juara-hackathon-nasional',
                'title' => 'Mahasiswa Ilmu Komputer Juara Hackathon Nasional 2026',
                'category' => 'Prestasi',
                'author' => 'Humas Universitas Negeri',
                'published_at' => CarbonImmutable::parse('2026-12-05'),
                'image' => 'https://picsum.photos/seed/kampus-berita-4/900/560',
                'image_alt' => 'Tim mahasiswa merayakan kemenangan hackathon',
                'excerpt' => 'Tim mahasiswa mengembangkan solusi digital untuk mendukung layanan kesehatan masyarakat dan berhasil meraih juara pertama.',
                'content' => [
                    'Tim mahasiswa dari program studi Informatika berhasil meraih juara pertama dalam Hackathon Nasional 2026. Kompetisi diikuti lebih dari seratus tim dari berbagai perguruan tinggi.',
                    'Tim mengembangkan aplikasi berbasis web untuk membantu kader kesehatan mencatat dan memantau data warga secara terintegrasi.',
                    'Dosen pembimbing menyampaikan bahwa prestasi ini menunjukkan kesiapan mahasiswa dalam menghadapi tantangan nyata di dunia kerja.',
                ],
            ],
            [
                'slug' => 'kerja-sama-industri-program-magang-bersertifikat',
                'title' => 'Kerja Sama Industri untuk Program Magang Bersertifikat',
                'category' => 'Kerja Sama',
                'author' => 'Kantor Kerja Sama',
                'published_at' => CarbonImmutable::parse('2026-11-28'),
                'image' => 'https://picsum.photos/seed/kampus-berita-5/900/560',
                'image_alt' => 'Penandatanganan kerja sama dengan mitra industri',
                'excerpt' => 'Kampus menjalin kerja sama dengan sejumlah perusahaan teknologi dan industri untuk membuka kesempatan magang bersertifikat.',
                'content' => [
                    'Universitas Negeri menandatangani perjanjian kerja sama dengan sejumlah perusahaan teknologi dan industri nasional. Kerja sama ini mencakup program magang bersertifikat bagi mahasiswa semester akhir.',
                    'Mahasiswa yang mengikuti program akan mendapatkan pembimbing dari kampus dan mentor dari perusahaan, serta sertifikat kompetensi yang diakui industri.',
                    'Program ini diharapkan memperkuat keterkaitan antara kurikulum perkuliahan dan kebutuhan dunia kerja.',
                ],
            ],
            [
                'slug' => 'seminar-nasional-transformasi-digital-pendidikan',
                'title' => 'Seminar Nasional Transformasi Digital Pendidikan',
                'category' => 'Akademik',
                'author' => 'Fakultas Ilmu Komputer',
                'published_at' => CarbonImmutable::parse('2026-11-20'),
                'image' => 'https://picsum.photos/seed/kampus-berita-6/900/560',
                'image_alt' => 'Peserta seminar nasional di auditorium kampus',
                'excerpt' => 'Seminar nasional membahas pemanfaatan kecerdasan artifisial dan pembelajaran adaptif di perguruan tinggi.',
                'content' => [
                    'Fakultas Ilmu Komputer menyelenggarakan Seminar Nasional Transformasi Digital Pendidikan yang dihadiri dosen, guru, dan mahasiswa dari berbagai daerah.',
                    'Narasumber membahas pemanfaatan kecerdasan artifisial dalam pembelajaran, pengelolaan data akademik, serta etika penggunaan teknologi di dunia pendidikan.',
                    'Seminar ditutup dengan lokakarya penyusunan strategi pembelajaran digital yang dapat diterapkan di kelas.',
                ],
            ],
            [
                'slug' => 'perpustakaan-pusat-perpanjang-jam-layanan-24-jam',
                'title' => 'Perpustakaan Pusat Perpanjang Jam Layanan 24 Jam',
                'category' => 'Kampus',
                'author' => 'Perpustakaan Pusat',
                'published_at' => CarbonImmutable::parse('2026-11-12'),
                'image' => 'https://picsum.photos/seed/kampus-berita-7/900/560',
                'image_alt' => 'Ruang baca Perpustakaan Pusat',
                'excerpt' => 'Layanan perpustakaan pusat kini tersedia 24 jam untuk mendukung kegiatan belajar dan riset mahasiswa.',
                'content' => [
                    'Perpustakaan Pusat Universitas Negeri resmi memperpanjang jam layanan menjadi 24 jam setiap hari. Kebijakan ini berlaku selama masa ujian dan persiapan tugas akhir.',
                    'Selain ruang baca, mahasiswa dapat memanfaatkan ruang diskusi kelompok, akses jurnal elektronik, dan layanan konsultasi literasi informasi.',
                    'Pengunjung diwajibkan menaati tata tertib perpustakaan dan menjaga ketertiban selama berada di lingkungan perpustakaan.',
                ],
            ],
            [
                'slug' => 'program-pengabdian-masyarakat-desa-binaan',
                'title' => 'Program Pengabdian Masyarakat di Desa Binaan Dimulai',
                'category' => 'Pengabdian',
                'author' => 'Lembaga Penelitian dan Pengabdian',
                'published_at' => CarbonImmutable::parse('2026-11-05'),
                'image' => 'https://picsum.photos/seed/kampus-berita-8/900/560',
                'image_alt' => 'Mahasiswa dan warga desa binaan berdiskusi',
                'excerpt' => 'Program pengabdian masyarakat melibatkan mahasiswa dan dosen dalam pendampingan literasi digital serta pengelolaan usaha warga.',
                'content' => [
                    'Program pengabdian masyarakat di desa binaan resmi dimulai. Kegiatan ini melibatkan mahasiswa dan dosen dari beberapa program studi.',
                    'Fokus program meliputi pendampingan literasi digital, pengelolaan usaha mikro, serta penyusunan profil desa berbasis data.',
                    'Warga desa menyambut baik program ini dan berharap pendampingan berkelanjutan dapat meningkatkan kesejahteraan masyarakat.',
                ],
            ],
            [
                'slug' => 'gelar-kesenian-mahasiswa-semester-ganjil',
                'title' => 'Gelar Kesenian Mahasiswa Semester Ganjil',
                'category' => 'Kemahasiswaan',
                'author' => 'Badan Eksekutif Mahasiswa',
                'published_at' => CarbonImmutable::parse('2026-10-28'),
                'image' => 'https://picsum.photos/seed/kampus-berita-9/900/560',
                'image_alt' => 'Pertunjukan seni mahasiswa di panggung kampus',
                'excerpt' => 'Gelar kesenian mahasiswa menampilkan pertunjukan musik, tari, dan teater sebagai wadah ekspresi kreatif.',
                'content' => [
                    'Badan Eksekutif Mahasiswa menyelenggarakan gelar kesenian semester ganjil di lapangan utama kampus. Acara ini terbuka untuk seluruh mahasiswa dan masyarakat sekitar.',
                    'Berbagai penampilan ditampilkan, mulai dari musik akustik, tari tradisional, hingga teater kolaborasi antarunit kegiatan mahasiswa.',
                    'Kegiatan ini diharapkan menjadi sarana mempererat kebersamaan serta mengapresiasi bakat seni mahasiswa.',
                ],
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-2026-2027',
                'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
                'category' => 'Akademik',
                'published_at' => CarbonImmutable::parse('2026-12-22'),
                'excerpt' => 'Ujian Akhir Semester Ganjil dilaksanakan 4–15 Januari 2027 sesuai jadwal masing-masing fakultas.',
                'content' => [
                    'Ujian Akhir Semester (UAS) Ganjil tahun akademik 2026/2027 dilaksanakan pada 4–15 Januari 2027. Mahasiswa wajib mengikuti jadwal ujian yang ditetapkan oleh masing-masing fakultas.',
                    'Mahasiswa harus membawa kartu tanda mahasiswa dan kartu ujian. Peserta ujian diharapkan hadir minimal 15 menit sebelum ujian dimulai.',
                    'Nilai akhir semester akan diumumkan melalui sistem informasi akademik.',
                ],
            ],
            [
                'slug' => 'pengisian-krs-semester-genap-2026-2027',
                'title' => 'Pengisian KRS Semester Genap 2026/2027',
                'category' => 'Akademik',
                'published_at' => CarbonImmutable::parse('2026-12-18'),
                'excerpt' => 'Pengisian KRS Semester Genap dibuka pada 1–12 Februari 2027 melalui sistem informasi akademik.',
                'content' => [
                    'Pengisian Kartu Rencana Studi (KRS) Semester Genap tahun akademik 2026/2027 dibuka pada 1–12 Februari 2027 melalui sistem informasi akademik.',
                    'Mahasiswa disarankan berkonsultasi dengan dosen pembimbing akademik sebelum menentukan mata kuliah yang diambil.',
                    'Kesalahan pengisian KRS menjadi tanggung jawab mahasiswa. Perubahan KRS hanya dapat dilakukan pada masa yang telah ditentukan.',
                ],
            ],
            [
                'slug' => 'batas-akhir-pembayaran-ukt-semester-genap',
                'title' => 'Batas Akhir Pembayaran UKT Semester Genap',
                'category' => 'Keuangan',
                'published_at' => CarbonImmutable::parse('2026-12-12'),
                'excerpt' => 'Pembayaran Uang Kuliah Tunggal Semester Genap paling lambat 31 Januari 2027.',
                'content' => [
                    'Pembayaran Uang Kuliah Tunggal (UKT) Semester Genap tahun akademik 2026/2027 paling lambat dilakukan pada 31 Januari 2027.',
                    'Mahasiswa dapat melakukan pembayaran melalui bank mitra atau kanal pembayaran daring yang tersedia.',
                    'Mahasiswa yang belum melunasi UKT tidak dapat melakukan pengisian KRS pada semester berjalan.',
                ],
            ],
            [
                'slug' => 'pemberitahuan-libur-nasional',
                'title' => 'Pemberitahuan Libur Nasional',
                'category' => 'Umum',
                'published_at' => CarbonImmutable::parse('2026-12-08'),
                'excerpt' => 'Kegiatan perkuliahan diliburkan pada hari libur nasional sesuai kalender akademik.',
                'content' => [
                    'Sehubungan dengan hari libur nasional, seluruh kegiatan perkuliahan dan layanan administrasi kampus diliburkan sesuai tanggal yang tercantum dalam kalender akademik.',
                    'Mahasiswa diimbau untuk memantau kalender akademik resmi agar tidak melewatkan informasi perubahan jadwal.',
                    'Kegiatan perkuliahan kembali berjalan normal pada hari kerja berikutnya.',
                ],
            ],
            [
                'slug' => 'pendaftaran-beasiswa-prestasi-akademik-2027',
                'title' => 'Pendaftaran Beasiswa Prestasi Akademik 2027',
                'category' => 'Kemahasiswaan',
                'published_at' => CarbonImmutable::parse('2026-12-01'),
                'excerpt' => 'Pendaftaran beasiswa prestasi akademik dibuka hingga 31 Januari 2027 bagi mahasiswa aktif.',
                'content' => [
                    'Pendaftaran Beasiswa Prestasi Akademik tahun 2027 dibuka bagi mahasiswa aktif yang memenuhi persyaratan akademik dan nonakademik.',
                    'Berkas pendaftaran meliputi transkrip nilai, sertifikat prestasi, dan surat rekomendasi dari program studi.',
                    'Seleksi dilakukan berdasarkan evaluasi berkas dan wawancara. Pengumuman penerima beasiswa akan disampaikan melalui portal kampus.',
                ],
            ],
        ];
    }

    public static function events(): array
    {
        $categories = self::eventCategories();

        $events = [
            ['pengisian-krs-semester-ganjil-2026-2027', 'Pengisian KRS Semester Ganjil 2026/2027', '2026/2027', 'Ganjil', 'krs', '2026-08-03', '2026-08-14', 'Mahasiswa mengisi Kartu Rencana Studi secara daring melalui sistem informasi akademik.', 'Sistem Informasi Akademik'],
            ['awal-perkuliahan-semester-ganjil-2026-2027', 'Awal Perkuliahan Semester Ganjil 2026/2027', '2026/2027', 'Ganjil', 'kuliah', '2026-08-17', null, 'Kegiatan perkuliahan semester ganjil dimulai sesuai jadwal yang ditetapkan oleh masing-masing fakultas.', 'Seluruh Fakultas'],
            ['batas-akhir-perubahan-krs-ganjil-2026-2027', 'Batas Akhir Perubahan KRS Semester Ganjil', '2026/2027', 'Ganjil', 'krs', '2026-08-28', null, 'Batas akhir perubahan Kartu Rencana Studi bagi mahasiswa.', 'Sistem Informasi Akademik'],
            ['libur-maulid-nabi-2026', 'Libur Maulid Nabi Muhammad SAW', '2026/2027', 'Ganjil', 'libur', '2026-08-26', null, 'Kegiatan perkuliahan dan layanan administrasi diliburkan.', 'Kampus'],
            ['ujian-tengah-semester-ganjil-2026-2027', 'Ujian Tengah Semester Ganjil 2026/2027', '2026/2027', 'Ganjil', 'uts', '2026-10-12', '2026-10-17', 'Pelaksanaan Ujian Tengah Semester sesuai jadwal fakultas.', 'Ruang Ujian'],
            ['libur-hari-raya-natal-2026', 'Libur Hari Raya Natal', '2026/2027', 'Ganjil', 'libur', '2026-12-25', null, 'Kegiatan perkuliahan diliburkan pada hari raya Natal.', 'Kampus'],
            ['libur-cuti-bersama-akhir-tahun-2026', 'Libur Cuti Bersama Akhir Tahun', '2026/2027', 'Ganjil', 'libur', '2026-12-28', '2026-12-31', 'Kegiatan perkuliahan dan layanan administrasi diliburkan.', 'Kampus'],
            ['ujian-akhir-semester-ganjil-2026-2027', 'Ujian Akhir Semester Ganjil 2026/2027', '2026/2027', 'Ganjil', 'uas', '2027-01-04', '2027-01-15', 'Pelaksanaan Ujian Akhir Semester sesuai jadwal fakultas.', 'Ruang Ujian'],
            ['pengumuman-nilai-ganjil-2026-2027', 'Pengumuman Nilai Akhir Semester Ganjil', '2026/2027', 'Ganjil', 'lainnya', '2027-01-25', null, 'Nilai akhir semester diumumkan melalui sistem informasi akademik.', 'Sistem Informasi Akademik'],

            ['pengisian-krs-semester-genap-2026-2027', 'Pengisian KRS Semester Genap 2026/2027', '2026/2027', 'Genap', 'krs', '2027-02-01', '2027-02-12', 'Mahasiswa mengisi Kartu Rencana Studi secara daring melalui sistem informasi akademik.', 'Sistem Informasi Akademik'],
            ['awal-perkuliahan-semester-genap-2026-2027', 'Awal Perkuliahan Semester Genap 2026/2027', '2026/2027', 'Genap', 'kuliah', '2027-02-15', null, 'Kegiatan perkuliahan semester genap dimulai sesuai jadwal fakultas.', 'Seluruh Fakultas'],
            ['libur-idul-fitri-2027', 'Libur Hari Raya Idul Fitri', '2026/2027', 'Genap', 'libur', '2027-03-08', '2027-03-15', 'Kegiatan perkuliahan dan layanan administrasi diliburkan.', 'Kampus'],
            ['ujian-tengah-semester-genap-2026-2027', 'Ujian Tengah Semester Genap 2026/2027', '2026/2027', 'Genap', 'uts', '2027-04-12', '2027-04-17', 'Pelaksanaan Ujian Tengah Semester sesuai jadwal fakultas.', 'Ruang Ujian'],
            ['ujian-akhir-semester-genap-2026-2027', 'Ujian Akhir Semester Genap 2026/2027', '2026/2027', 'Genap', 'uas', '2027-06-07', '2027-06-18', 'Pelaksanaan Ujian Akhir Semester sesuai jadwal fakultas.', 'Ruang Ujian'],
            ['wisuda-periode-ii-2027', 'Wisuda Periode II Tahun 2027', '2026/2027', 'Genap', 'lainnya', '2027-06-26', null, 'Upacara wisuda periode II bagi lulusan tahun akademik 2026/2027.', 'Auditorium Kampus'],

            ['pengisian-krs-semester-ganjil-2025-2026', 'Pengisian KRS Semester Ganjil 2025/2026', '2025/2026', 'Ganjil', 'krs', '2025-08-04', '2025-08-15', 'Mahasiswa mengisi Kartu Rencana Studi secara daring.', 'Sistem Informasi Akademik'],
            ['awal-perkuliahan-semester-ganjil-2025-2026', 'Awal Perkuliahan Semester Ganjil 2025/2026', '2025/2026', 'Ganjil', 'kuliah', '2025-08-18', null, 'Kegiatan perkuliahan semester ganjil dimulai.', 'Seluruh Fakultas'],
            ['ujian-akhir-semester-ganjil-2025-2026', 'Ujian Akhir Semester Ganjil 2025/2026', '2025/2026', 'Ganjil', 'uas', '2026-01-05', '2026-01-16', 'Pelaksanaan Ujian Akhir Semester sesuai jadwal fakultas.', 'Ruang Ujian'],

            ['pengisian-krs-semester-genap-2025-2026', 'Pengisian KRS Semester Genap 2025/2026', '2025/2026', 'Genap', 'krs', '2026-02-02', '2026-02-13', 'Mahasiswa mengisi Kartu Rencana Studi secara daring.', 'Sistem Informasi Akademik'],
            ['ujian-akhir-semester-genap-2025-2026', 'Ujian Akhir Semester Genap 2025/2026', '2025/2026', 'Genap', 'uas', '2026-06-08', '2026-06-19', 'Pelaksanaan Ujian Akhir Semester sesuai jadwal fakultas.', 'Ruang Ujian'],
            ['wisuda-periode-i-2026', 'Wisuda Periode I Tahun 2026', '2025/2026', 'Genap', 'lainnya', '2026-06-27', null, 'Upacara wisuda periode I bagi lulusan tahun akademik 2025/2026.', 'Auditorium Kampus'],
        ];

        return array_map(function (array $event) use ($categories) {
            [$id, $title, $year, $semester, $category, $start, $end, $description, $location] = $event;

            return [
                'id' => $id,
                'title' => $title,
                'academic_year' => $year,
                'semester' => $semester,
                'category' => $category,
                'category_label' => $categories[$category]['label'],
                'category_color' => $categories[$category]['color'],
                'start_date' => CarbonImmutable::parse($start),
                'end_date' => $end ? CarbonImmutable::parse($end) : null,
                'description' => $description,
                'location' => $location,
            ];
        }, $events);
    }

    public static function eventCategories(): array
    {
        return [
            'krs' => ['label' => 'KRS', 'color' => 'primary'],
            'kuliah' => ['label' => 'Kuliah', 'color' => 'secondary'],
            'uts' => ['label' => 'UTS', 'color' => 'warning'],
            'uas' => ['label' => 'UAS', 'color' => 'error'],
            'libur' => ['label' => 'Libur', 'color' => 'success'],
            'lainnya' => ['label' => 'Lainnya', 'color' => 'secondary'],
        ];
    }

    public static function academicYears(): array
    {
        return [
            '2026/2027' => '2026/2027',
            '2025/2026' => '2025/2026',
            '2024/2025' => '2024/2025 (Belum tersedia)',
        ];
    }

    public static function semesters(): array
    {
        return [
            'ganjil' => 'Ganjil',
            'genap' => 'Genap',
        ];
    }

    public static function faculties(): array
    {
        return [
            [
                'name' => 'Fakultas Teknik',
                'icon' => 'engineering',
                'description' => 'Teknik Sipil, Teknik Elektro, Teknik Mesin, dan Arsitektur.',
            ],
            [
                'name' => 'Fakultas Ilmu Komputer',
                'icon' => 'computer',
                'description' => 'Informatika, Sistem Informasi, dan Teknologi Informasi.',
            ],
            [
                'name' => 'Fakultas Ekonomi & Bisnis',
                'icon' => 'monitoring',
                'description' => 'Manajemen, Akuntansi, dan Ekonomi Pembangunan.',
            ],
            [
                'name' => 'Fakultas Sains & Kesehatan',
                'icon' => 'biotech',
                'description' => 'Biologi, Kimia, Fisika, dan Ilmu Kesehatan.',
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'name' => 'Perpustakaan Pusat 24 Jam',
                'icon' => 'local_library',
                'description' => 'Ruang baca nyaman, ribuan koleksi cetak, dan akses jurnal elektronik sepanjang hari.',
            ],
            [
                'name' => 'Laboratorium Terpadu',
                'icon' => 'science',
                'description' => 'Perlengkapan riset modern untuk mendukung praktikum dan penelitian lintas bidang.',
            ],
            [
                'name' => 'Jaringan Kampus Terintegrasi',
                'icon' => 'wifi',
                'description' => 'Akses internet cepat dan jaringan nirkabel yang menjangkau seluruh area kampus.',
            ],
            [
                'name' => 'Gelanggang Olahraga & Klinik',
                'icon' => 'sports_soccer',
                'description' => 'Sarana olahraga lengkap serta layanan kesehatan dasar bagi mahasiswa dan staf.',
            ],
        ];
    }
}
