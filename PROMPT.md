# Rangkuman Prompt Proyek — Portal Universitas Negeri (UAS Web)

Dokumen ini berisi seluruh prompt yang digunakan selama pengerjaan proyek Portal Universitas Negeri dengan modul khusus Kalender Akademik (`academic_events`).

---

## 1. Prompt Desain (Google Stitch)

```text
Desain portal web "Universitas Negeri" berbahasa Indonesia, responsif (mobile 360 px dan desktop 1366 px).
Gaya: resmi, bersih, warna utama biru tua, aksen emas, latar putih, font sans-serif.

Halaman:
1. Beranda: navbar, hero, sambutan rektor, berita terbaru (3 kartu), pengumuman, visi-misi, program studi, fasilitas, footer.
2. Kalender akademik: filter tahun akademik dan semester (ganjil/genap), daftar kegiatan berisi tanggal, judul, dan label kategori, serta tampilan kosong jika tidak ada data.
3. Daftar berita dengan paginasi, dan detail berita.
4. Login admin.
5. Dashboard admin dengan sidebar, tabel kalender akademik, dan form tambah/ubah kegiatan.
```

---

## 2. Prompt Frontend (Tugas 8 — OpenCode)

### F1. Layout dan Komponen Dasar
```text
Peran: kamu front-end developer Laravel 13.
Konteks: baca AGENTS.md dan design/RINGKASAN.md (JANGAN baca design/beranda.html karena ukurannya sangat besar). Stack: Laravel 13, Blade, Tailwind CSS (via Vite), Alpine.js.
Tugas:
1. Pastikan Alpine.js sudah terpasang di package.json dan import di resources/js/app.js.
2. Buat layout resources/views/layouts/public.blade.php (navbar responsif dengan mobile menu drawer memakai Alpine.js, slot konten, dan footer) sesuai struktur & teks di design/RINGKASAN.md.
3. Muat font Google: "Red Hat Text", "Instrument Sans", "Spline Sans Mono", dan ikon "Material Symbols Outlined" di head. Simpan warna & font dari design/RINGKASAN.md sebagai token di CSS Tailwind (@theme) di resources/css/app.css.
4. Buat komponen Blade di resources/views/components/:
   - news-card.blade.php
   - announcement-item.blade.php
   - event-card.blade.php
   - section-title.blade.php
   - pagination.blade.php (bergaya Tailwind)
Batasan: tidak ada logika bisnis di Blade, teks berbahasa Indonesia, tombol minimal tinggi 44px.
Selesai bila: npm run build sukses dan layout rapi di lebar 360 px dan 1366 px.
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### F2. Halaman Publik dengan Data Dummy
```text
Tugas: buat halaman publik berikut sesuai struktur di design/RINGKASAN.md, memakai data dummy (array di controller) karena database belum ada:
- Beranda (/): hero, sambutan rektor, 3 berita terbaru, pengumuman resmi, visi-misi, program studi & fakultas, fasilitas kampus.
- Daftar & detail berita: /berita dan /berita/{slug}
- Daftar & detail pengumuman: /pengumuman dan /pengumuman/{slug}
- Kalender akademik: /kalender-akademik dengan filter tahun akademik (select) dan semester (tombol Ganjil/Genap) lewat query string, daftar kegiatan berurut tanggal mulai, label warna per kategori (krs, kuliah, uts, uas, libur, lainnya), dan empty state bila tidak ada data.
Batasan: controller tipis, view memakai komponen dari F1, semua tautan memakai route() bernama.
Selesai bila: semua halaman terbuka tanpa galat dan filter kalender mengubah daftar kegiatan.
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### F3. Responsif dan Kerapian
```text
Tugas: periksa semua halaman publik (Beranda, Berita, Detail Berita, Pengumuman, Kalender Akademik) pada lebar 360 px dan 1366 px. Perbaiki jika ada teks terpotong, overflow horizontal, gambar tidak proporsional, dan target sentuh di bawah 44 px. Pastikan setiap gambar punya atribut alt dan heading berurutan (tepat satu h1 per halaman).
Selesai bila: tidak ada scroll horizontal pada 360 px. Laporkan daftar perbaikan yang dilakukan.
```

---

## 3. Prompt Backend (Tugas 9 — OpenCode)

### B1. Migration, Model, Factory, Seeder
```text
Peran: kamu back-end developer Laravel 13.
Konteks: baca AGENTS.md. Database lokal MySQL, nanti pindah ke PostgreSQL (Supabase), jadi kode harus netral terhadap database.
Tugas:
1. Tambah kolom role (string, default 'editor') pada tabel users.
2. Buat migration, model, dan factory untuk: news, announcements, study_programs, facilities, pages, academic_events (minimal kolom: title, slug unik berindeks jika konten publik, body/description, image, is_published boolean, dan pada academic_events wajib ada academic_year, semester, category, start_date, end_date).
3. Gunakan string untuk semester dan category (jangan enum database). Tambahkan index pada academic_events (academic_year, semester, start_date).
4. Buat seeder: satu admin dan satu editor (email dan password diambil dari env ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD, jangan di-hardcode), contoh isi untuk semua tabel, dan minimal 12 kegiatan kalender untuk dua tahun akademik (mis. 2025/2026 dan 2026/2027).
Batasan: tanpa SQL mentah, casting tipe di model, $fillable terdefinisi.
Selesai bila: php artisan migrate:fresh --seed sukses.
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### B2. Autentikasi dan Role Middleware
```text
Tugas:
1. Buat login dan logout berbasis session dengan Blade (tanpa starter kit), form login mengikuti design/RINGKASAN.md, validasi lewat Form Request, dan throttle login.
2. Buat middleware EnsureRole (alias 'role') yang menolak dengan 403 bila role tidak sesuai. Daftarkan di bootstrap/app.php.
3. Grup route /admin dengan middleware auth. Admin boleh semua modul. Editor hanya berita, pengumuman, dan kalender akademik. Manajemen pengguna, program studi, fasilitas, dan halaman hanya admin.
4. Buat layout admin (sidebar, navbar, flash message) mengikuti design/RINGKASAN.md. Menu yang tidak boleh diakses tidak tampil untuk editor.
Selesai bila: editor yang membuka /admin/users mendapat 403.
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### B3. CRUD Konten Admin
```text
Tugas: buat CRUD admin (index berpaginasi 10 data, create, edit, delete dengan konfirmasi Alpine) untuk: news, announcements, study_programs, facilities, pages, users.
Aturan: Form Request per modul, slug dibuat otomatis dari judul dan dijamin unik (tambah sufiks bila bentrok), unggah gambar (jpg/png/webp, maks 2 MB) lewat Storage facade pada disk default, gambar lama dihapus saat diganti. Tampilkan pesan galat validasi dalam bahasa Indonesia.
Selesai bila: seluruh CRUD berjalan dan gambar tampil di halaman publik.
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### B4. Modul Khusus Kalender Akademik
```text
Tugas: buat modul kalender akademik.
Admin dan editor: CRUD academic_events dengan validasi: title wajib, end_date >= start_date, academic_year berformat YYYY/YYYY dan tahun kedua = tahun pertama + 1, semester in:ganjil,genap, category in:krs,kuliah,uts,uas,libur,lainnya.
Publik: halaman /kalender-akademik membaca database. Filter tahun akademik dan semester lewat query string, default tahun akademik terbaru dan semester ganjil. Hanya tampilkan is_published = true, urut start_date. Buat query scope di model (misal scopePublished, scopeForSemester). Dropdown tahun akademik diisi dari data (distinct) yang terbit. Paginasi dengan withQueryString().
Selesai bila: mengganti filter mengubah hasil dan tautan paginasi mempertahankan filter. Jelaskan query yang dihasilkan.
```

### B5. Halaman Publik Memakai Database
```text
Tugas: ganti data dummy di halaman publik dengan data dari database. Hanya konten terbit yang tampil. Gunakan eager loading bila perlu, paginasi pada daftar berita dan pengumuman, route model binding memakai slug, dan 404 untuk slug yang tidak ada.
Selesai bila: tidak ada data dummy tersisa (cari dengan grep).
Setelah selesai, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya.
```

### B6. Feature Test (PHPUnit)
```text
Tugas: tulis minimal 7 feature test (PHPUnit) memakai RefreshDatabase dan factory:
1. Pengunjung membuka beranda dan kalender (200).
2. Filter kalender hanya menampilkan kegiatan sesuai tahun akademik dan semester terpilih, dan menyembunyikan yang tidak terbit.
3. Tamu yang membuka /admin diarahkan ke login.
4. Login dengan kredensial benar dan salah.
5. Admin dapat membuat kegiatan kalender valid.
6. Validasi menolak end_date sebelum start_date.
7. Editor yang membuka manajemen pengguna mendapat 403.
Selesai bila: php artisan test hijau. Jangan mengubah kode aplikasi hanya agar test lolos tanpa menjelaskan alasannya.
```

---

## 4. Prompt Database & Deploy (Tugas 11 & 12 — OpenCode)

### D1. Kesiapan PostgreSQL
```text
Konteks: aplikasi akan berjalan di PostgreSQL (Supabase) dan Vercel. Baca AGENTS.md.
Tugas: audit seluruh migration, seeder, dan query. Cari hal yang tidak kompatibel dengan PostgreSQL: SQL mentah khusus MySQL, enum, perbandingan boolean, LIKE yang bergantung collation, dan urutan sequence setelah seeding dengan id eksplisit. Perbaiki yang ditemukan dan jelaskan satu per satu. Jangan mengubah perilaku aplikasi.
Selesai bila: migrate:fresh --seed berhasil di MySQL lokal dan php artisan test tetap hijau.
```

### D2. Supabase Storage
```text
Tugas: pindahkan unggahan gambar ke Supabase Storage lewat driver S3.
1. composer require league/flysystem-aws-s3-v3 "^3.0".
2. Di config/filesystems.php pastikan disk s3 memakai env AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET, AWS_ENDPOINT, AWS_URL, use_path_style_endpoint = true, throw = true.
3. Semua kode unggah dan hapus memakai Storage::disk(config('filesystems.default')) agar lokal tetap memakai disk public dan online memakai s3. Tambahkan accessor image_url di model yang punya gambar.
4. Perbarui .env.example dengan variabel baru (tanpa nilai rahasia).
Selesai bila: di lokal masih berjalan, dan jelaskan variabel apa yang harus diisi di .env.supabase.
```

### D3. Berkas Deploy Vercel (FrankenPHP)
```text
Konteks: Vercel menjalankan Laravel lewat container FrankenPHP. Panduan resmi: https://vercel.com/kb/guide/laravel-php-with-docker
Tugas: tambahkan Caddyfile, Dockerfile, .dockerignore, dan vercel.json di root sesuai panduan itu, dengan penyesuaian:
- Tambahkan stage Node untuk menjalankan npm ci dan npm run build, lalu salin public/build ke image PHP.
- Tambahkan ekstensi pdo_pgsql pada install-php-extensions.
- Hapus ENV SESSION_DRIVER dan CACHE_STORE bawaan contoh (nilainya diatur lewat environment Vercel: database).
- Jangan menjalankan php artisan config:cache saat build. event:cache dan view:cache boleh.
- Tambahkan trustProxies(at: '*') di bootstrap/app.php agar URL https benar.
- Pastikan .env tidak masuk image.
Selesai bila: docker build berhasil (jika Docker tersedia) dan jelaskan setiap berkas.
```