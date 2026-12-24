# AGENTS.md — Portal Universitas Negeri (UAS Web)

## Konteks & Status Proyek
- Aplikasi portal web **Universitas Negeri** dengan modul khusus **Kalender Akademik** (`academic_events`, filter tahun akademik & semester).
- Stack wajib: Laravel 13, Blade, Tailwind CSS (Vite), Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Supabase Storage (S3), deploy di Vercel (FrankenPHP).
- Bahasa UI, teks, dan pesan validasi: **Bahasa Indonesia**.
- Lingkungan lokal: Windows, PowerShell, Laragon.
- Spesifikasi pengerjaan ada di `docs/` (`prompt-frontend.md`, `prompt-backend.md`, `prompt-deploy.md`, `PANDUAN_UAS_ABSEN1.md`).

## Alur Kerja
- Kerjakan bertahap sesuai prompt yang diberikan (F1–F3, B1–B6, D1–D3). Jangan menumpuk perubahan.
- Setelah selesai mengubah kode, jelaskan secara singkat berkas yang dibuat/diubah dan alasannya agar mudah dipahami saat demo.
- Perintah dev (PowerShell): gunakan `php artisan serve` dan `npm run dev` (jangan andalkan `php artisan pail` karena ekstensi `pcntl` tidak tersedia di Windows).

## Aturan Kode & Database
- Kode harus **netral terhadap database** (kompatibel MySQL lokal dan PostgreSQL Supabase).
- **Jangan** gunakan SQL mentah khusus MySQL atau `enum` di database. Gunakan `string` untuk `role`, `semester`, dan `category`.
- Gunakan `is_published` (boolean), slug unik dengan index, dan index pada `academic_events` (`academic_year`, `semester`, `start_date`).
- Validasi selalu di server memakai Form Request.
- Upload gambar lewat `Storage::disk(config('filesystems.default'))` agar lokal memakai disk `public` dan production memakai `s3` (Supabase Storage). Hapus gambar lama saat diganti.

## Hak Akses (Role)
- `admin`: akses penuh ke semua modul.
- `editor`: hanya Berita, Pengumuman, dan Kalender Akademik. Akses ke `/admin/users` (dan modul khusus admin lainnya seperti program studi, fasilitas, halaman) wajib menghasilkan **403**.

## Frontend & Desain
- **Wajib** mengacu ke `design/RINGKASAN.md` (jangan membaca `design/beranda.html` secara penuh karena ukurannya ~6,9 MB).
- Warna utama: Primary `#1E56A0`, Charcoal `#2D343E`, Surface `#FFFFFF` / `#F5F8FC`.
- Font: `"Red Hat Text"` (display/headline), `"Instrument Sans"` (title/body/label), `"Spline Sans Mono"` (mono), dan ikon `Material Symbols Outlined`.
- Responsif wajib rapi di lebar **360 px** (mobile) dan **1366 px** (desktop) tanpa scroll horizontal.

## Keamanan
- Jangan pernah menulis API key, password, atau isi `.env` ke dalam kode atau Git.
- Kredensial seeder diambil dari `env('ADMIN_EMAIL')`, `env('ADMIN_PASSWORD')`, `env('EDITOR_EMAIL')`, dan `env('EDITOR_PASSWORD')`.