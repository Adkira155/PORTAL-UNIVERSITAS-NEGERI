# Prompt database dan deploy (Tugas 11 dan 12)

## D1. Kesiapan PostgreSQL

```
Konteks: aplikasi akan berjalan di PostgreSQL (Supabase) dan Vercel. Baca AGENTS.md.
Tugas: audit seluruh migration, seeder, dan query. Cari hal yang tidak kompatibel dengan PostgreSQL: SQL mentah khusus MySQL, enum, perbandingan boolean, LIKE yang bergantung collation, dan urutan sequence setelah seeding dengan id eksplisit. Perbaiki yang ditemukan dan jelaskan satu per satu. Jangan mengubah perilaku aplikasi.
Selesai bila: migrate:fresh --seed berhasil di MySQL lokal dan php artisan test tetap hijau.
```

## D2. Supabase Storage

```
Tugas: pindahkan unggahan gambar ke Supabase Storage lewat driver S3.
1. composer require league/flysystem-aws-s3-v3 "^3.0".
2. Di config/filesystems.php pastikan disk s3 memakai env AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET, AWS_ENDPOINT, AWS_URL, use_path_style_endpoint = true, throw = true.
3. Semua kode unggah dan hapus memakai Storage::disk(config('filesystems.default')) agar lokal tetap memakai disk public dan online memakai s3. Tambahkan accessor image_url di model yang punya gambar.
4. Perbarui .env.example dengan variabel baru (tanpa nilai rahasia).
Selesai bila: di lokal masih berjalan, dan jelaskan variabel apa yang harus diisi di .env.supabase.
```

## D3. Berkas deploy Vercel

```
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
