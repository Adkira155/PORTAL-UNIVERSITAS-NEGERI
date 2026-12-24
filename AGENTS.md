# AGENTS.md — Portal Universitas Negeri (UAS Web)

## Konteks Proyek
- Aplikasi portal web **Universitas Negeri** dengan modul khusus **Kalender Akademik** (`academic_events`, filter tahun akademik & semester).
- Stack: Laravel 13, Blade, Tailwind CSS (Vite), Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Supabase Storage (S3), deploy di Vercel (FrankenPHP).
- Bahasa UI dan pesan validasi: **Bahasa Indonesia**.

## Aturan Kode & Database
- Kode harus netral terhadap database (kompatibel MySQL dan PostgreSQL).
- **Jangan** gunakan SQL mentah khusus MySQL atau `enum` di database (gunakan `string` untuk `role`, `semester`, `category`).
- Gunakan `is_published` (boolean), slug unik dengan index, dan index pada `academic_events` (`academic_year`, `semester`, `start_date`).
- Validasi selalu di server memakai Form Request.
- Upload gambar lewat `Storage::disk(config('filesystems.default'))` agar lokal pakai `public` dan production pakai `s3`.

## Hak Akses (Role)
- `admin`: akses semua modul.
- `editor`: hanya Berita, Pengumuman, dan Kalender Akademik. Akses ke `/admin/users` (dan modul khusus admin lainnya) wajib menghasilkan **403**.

## Frontend & Desain
- Gunakan acuan `design/RINGKASAN.md` (jangan membaca file `design/beranda.html` secara penuh karena ukurannya sangat besar).
- Font: `"Red Hat Text"`, `"Instrument Sans"`, dan ikon `Material Symbols Outlined`.
- Responsif wajib rapi di lebar **360 px** (mobile) dan **1366 px** (desktop) tanpa scroll horizontal.

## Keamanan
- Jangan pernah menulis API key, password, atau isi `.env` ke dalam kode atau Git.
- Kredensial seeder diambil dari `env('ADMIN_EMAIL')`, `env('ADMIN_PASSWORD')`, `env('EDITOR_EMAIL')`, `env('EDITOR_PASSWORD')`.