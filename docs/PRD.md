# PRD — Portal Universitas Negeri

**Project:** 001, Universitas Negeri · **Modul khusus:** Kalender Akademik dengan filter semester
**Penyusun:** Adinda Ridha Salsabila (C030325002)

## 1. Latar belakang dan tujuan

Kampus membutuhkan satu portal resmi yang responsif dan mudah dikelola. Pengunjung dapat membaca informasi kampus dan jadwal akademik. Admin dan editor dapat mengelola konten tanpa mengubah kode.

## 2. Pengguna

| Pengguna | Kebutuhan |
|---|---|
| Pengunjung (mahasiswa, dosen, masyarakat) | Membaca profil, berita, pengumuman, dan jadwal akademik tanpa login |
| Editor | Mengelola berita, pengumuman, dan kalender akademik |
| Admin | Mengelola seluruh konten dan akun pengguna |

## 3. Fitur publik

| Halaman | Alamat | Isi |
|---|---|---|
| Beranda | `/` | Navbar, hero, sambutan rektor, 3 berita terbaru, pengumuman, visi-misi, program studi, fasilitas, footer |
| Berita | `/berita`, `/berita/{slug}` | Daftar berpaginasi (6 per halaman) dan detail |
| Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar berpaginasi (10 per halaman) dan detail |
| Kalender akademik | `/kalender-akademik` | Jadwal dengan filter tahun akademik dan semester |
| Halaman statis | `/halaman/{slug}` | Tentang kampus, visi dan misi, tata kelola |
| Program studi dan fasilitas | `/program-studi`, `/fasilitas` | Diarahkan ke bagian terkait di beranda |
| Login | `/login` | Masuk ke panel admin |

Hanya konten terbit (`is_published = true`) yang tampil. Slug yang tidak ada menghasilkan 404.

## 4. Modul khusus: Kalender Akademik

- Filter lewat query string `?academic_year=2026/2027&semester=ganjil`.
- Nilai bawaan: tahun akademik terbaru dan semester ganjil. Nilai yang tidak valid kembali ke nilai bawaan.
- Pilihan tahun akademik diambil dari data yang terbit.
- Urutan berdasarkan tanggal mulai, 10 data per halaman, dan paginasi mempertahankan filter.
- Kategori: `krs`, `kuliah`, `uts`, `uas`, `libur`, `lainnya`, masing-masing berlabel warna.
- Bila tidak ada data, tampil keterangan kosong.

## 5. Fitur admin

- Login dan logout berbasis session. Setelah 5 kali gagal, login ditahan sementara.
- Dashboard ringkasan konten.
- CRUD berita, pengumuman, kalender akademik, program studi, fasilitas, halaman, dan pengguna, dengan 10 data per halaman dan konfirmasi sebelum menghapus.
- Unggah gambar JPG, PNG, atau WebP maksimal 2 MB. Gambar lama dihapus saat diganti.
- Slug dibuat otomatis dan unik.

## 6. Hak akses

| Modul | Admin | Editor | Tamu |
|---|:---:|:---:|:---:|
| Dashboard | Ya | Ya | Tidak |
| Berita, pengumuman, kalender akademik | Ya | Ya | Tidak |
| Program studi, fasilitas, halaman | Ya | Tidak (403) | Tidak |
| Manajemen pengguna | Ya | Tidak (403) | Tidak |

Tamu yang membuka `/admin` diarahkan ke login.

## 7. Data

| Tabel | Kolom utama |
|---|---|
| `users` | name, email (unik), password, role (`admin`/`editor`) |
| `news` | title, slug, category, author, excerpt, content, image, image_alt, published_at, is_published |
| `announcements` | title, slug, category, excerpt, content, image, published_at, is_published |
| `study_programs` | name, slug, degree, faculty, description, image, is_published |
| `facilities` | name, slug, icon, description, image, is_published |
| `pages` | title, slug, body, image, is_published |
| `academic_events` | title, slug, description, location, image, academic_year, semester, category, start_date, end_date, is_published |

Semua slug unik. `academic_events` memiliki indeks (`academic_year`, `semester`, `start_date`).

## 8. Aturan validasi kalender

- `title` wajib, maksimal 200 karakter.
- `academic_year` berformat `YYYY/YYYY`, dan tahun kedua = tahun pertama + 1.
- `semester` hanya `ganjil` atau `genap`.
- `start_date` wajib. `end_date` boleh kosong, tetapi tidak boleh sebelum `start_date`.

Semua validasi dilakukan di server dengan Form Request, dan pesannya berbahasa Indonesia.

## 9. Kebutuhan non-fungsional

- Stack: Laravel 13, Blade, Tailwind CSS (Vite), Alpine.js.
- Database: MySQL (lokal), PostgreSQL Supabase (online). Kode netral terhadap database.
- Gambar: disk `public` (lokal), Supabase Storage lewat S3 (online).
- Deploy: Vercel dengan runtime `vercel-php@0.8.0`.
- Tampilan rapi pada lebar 360 px dan 1366 px, target sentuh minimal 44 px.
- `.env`, API key, dan password tidak disimpan di Git.

## 10. Kriteria selesai

1. Semua halaman publik terbuka, dan filter kalender mengubah hasil.
2. CRUD admin berjalan sesuai hak akses, dan editor mendapat 403 pada manajemen pengguna.
3. `php artisan test` hijau dengan minimal 5 feature test.
4. `migrate --seed` berhasil di MySQL dan PostgreSQL.
5. Supabase Data API nonaktif, dan gambar tersimpan di Storage.
6. Situs Vercel dapat diakses, baik halaman publik maupun admin.
