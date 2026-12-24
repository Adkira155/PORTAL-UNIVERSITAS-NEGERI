# Portal Universitas Negeri

Aplikasi web **Portal Universitas Negeri** dengan modul khusus **Kalender Akademik dan Filter Semester**, dibangun menggunakan **Laravel 13** sebagai tugas Ujian Akhir Semester (UAS) mata kuliah **Desain Web** di Politeknik Negeri Banjarmasin. Portal ini menyediakan informasi resmi kampus bagi publik sekaligus panel admin berbasis peran (*role*) untuk mengelola seluruh konten.

- **Demo Online (Vercel):** https://portal-universitas-negeri.vercel.app/
- **Repositori GitHub:** https://github.com/Adkira155/PORTAL-UNIVERSITAS-NEGERI
- **Penyusun:** Adinda Ridha Salsabila (NIM. C030325002)

---

## Fitur Utama

### Halaman Publik
- **Beranda:** Menampilkan hero section, sambutan rektor, berita terbaru, pengumuman resmi, visi-misi, program studi & fakultas, serta fasilitas kampus.
- **Kalender Akademik (Modul Khusus):** Jadwal kegiatan registrasi, perkuliahan, ujian, hingga wisuda dengan fitur **Filter Tahun Akademik** dan **Semester (Ganjil/Genap)**.
- **Berita & Pengumuman:** Halaman daftar berita/pengumuman dengan paginasi serta halaman detail berbasis *slug*.
- **Profil & Akademik:** Informasi Program Studi, Fasilitas Kampus, dan Halaman Statis.

### Panel Admin
- **Autentikasi & Otorisasi:** Login/logout berbasis session dengan pembatasan akses menggunakan middleware `EnsureRole`.
  - **Admin:** Akses penuh ke seluruh modul (Berita, Pengumuman, Kalender Akademik, Program Studi, Fasilitas, Halaman Statis, dan Manajemen Pengguna).
  - **Editor:** Hanya dapat mengelola Berita, Pengumuman, dan Kalender Akademik (akses ke modul lain ditolak dengan HTTP `403`).
- **Manajemen Konten (CRUD):** Pengelolaan penuh seluruh data beserta validasi sisi server berbahasa Indonesia, *slug* unik otomatis, dan unggah gambar (maks. 2 MB) ke penyimpanan cloud.

---

## Rancangan Basis Data

Skema basis data dirancang netral (kompatibel MySQL dan PostgreSQL) tanpa SQL mentah atau tipe `enum` khusus:
- `users` (dilengkapi kolom `role`: `admin` / `editor`)
- `news` (berita kampus)
- `announcements` (pengumuman resmi)
- `study_programs` (program studi & fakultas)
- `facilities` (fasilitas kampus)
- `pages` (halaman statis)
- `academic_events` (modul khusus kalender akademik dengan kolom `academic_year`, `semester`, `category`, `start_date`, `end_date`, `location`, `description`, dan `is_published` yang dilengkapi indeks)

---

## Teknologi yang Digunakan

- **Backend:** PHP (8.4 lokal / 8.5 runtime `vercel-php@0.9.0`) & **Laravel 13**
- **Frontend:** Blade Template Engine, **Tailwind CSS** (via Vite), dan **Alpine.js**
- **Basis Data:** MySQL (lokal) & **PostgreSQL (Supabase)** (produksi)
- **Penyimpanan Berkas:** **Supabase Storage** (protokol S3, bucket publik `uploads`)
- **Pengujian:** PHPUnit (`AcademicEventTest`, `AdminCrudTest`, `AuthAndRoleTest`, `ExampleTest`) — **31 passed (217 assertions)**
- **Deployment:** **Vercel** (`api/index.php`, `vercel.json`, `.vercelignore`)
- **Alat Bantu Pengembangan:** Google Stitch, Antigravity IDE (MCP Stitch), OpenCode, Git/GitHub

---

## Dokumentasi & Struktur Proyek

Proyek ini dilengkapi dengan dokumentasi pengembangan dan desain:

- `docs/PRD.md` — *Product Requirements Document* (spesifikasi & kebutuhan fitur)
- `AGENTS.md` — Panduan konteks proyek dan batasan teknis untuk agen AI
- `PROMPT.md` & `docs/prompt-*.md` — Kumpulan prompt desain, frontend, backend, dan deployment
- `docs/revisi-desain.md` — Catatan riwayat revisi desain
- `design/` — Hasil ekspor desain UI dari Google Stitch (`beranda.html`, `kalender-akademik.html`, `daftar_berita.html`, `detail_berita.html`, `login_admin.html`, `dashboard_admin_kalender_akademik.html`, dan `RINGKASAN.md`)

---

## Cara Menjalankan di Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/Adkira155/PORTAL-UNIVERSITAS-NEGERI.git](https://github.com/Adkira155/PORTAL-UNIVERSITAS-NEGERI.git)
   cd PORTAL-UNIVERSITAS-NEGERI