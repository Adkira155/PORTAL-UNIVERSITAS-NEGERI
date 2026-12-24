# Panduan Lengkap UAS Web — Project 1 (Universitas Negeri, Kalender Akademik)

Panduan ini mengikuti 12 tugas di soal. Versi dan langkah dicek pada 24 Desember 2026. Tampilan situs dan perintah bisa berubah, jadi bila ada yang berbeda, ikuti halaman resmi dan screenshot galatnya ke agen.

Aturan kerja selama pengerjaan:
- Satu langkah kecil, lalu **jalankan, cek sendiri, commit**. Jangan menumpuk perubahan.
- Simpan semua prompt di `docs/` dan semua screenshot di `docs/screenshots/` sejak awal.
- Jangan mengirim atau meng-commit `.env`, API key, dan password.
- Kamu harus bisa menjelaskan setiap berkas saat demo. Setelah agen selesai, minta: "jelaskan berkas yang kamu ubah dan alasannya", lalu baca kodenya.

## Jadwal (21–29 Desember)

| Hari | Target |
|---|---|
| 21–22 | Persiapan, Tugas 3–5 (Stitch) |
| 23 | Tugas 6–7 (MCP, OpenCode, Laravel) |
| 24 | Tugas 8 (frontend) |
| 25–26 | Tugas 9 (backend, test) |
| 27 | Tugas 10–11 (Supabase) |
| 28 | Tugas 12 (Vercel) dan uji akhir |
| 29 | Laporan PDF, video, kumpul di Edlink |

---

## 0. Persiapan perangkat dan akun

**Windows (disarankan Laragon):** unduh Laragon Full dari laragon.org. Laragon menyediakan PHP, MySQL, Composer, Node, dan Git. Pastikan PHP **8.3 atau lebih baru** (Laravel 13 mewajibkan PHP 8.3–8.5). Jika bawaannya lebih rendah, tambahkan versi PHP baru lewat menu Laragon, lalu pilih itu. macOS: pakai Laravel Herd atau Homebrew.

Cek di terminal:

```bash
php -v          # 8.3 / 8.4 / 8.5
composer -V
node -v         # 20 ke atas
npm -v
git --version
```

Akun yang dibutuhkan: Google (Stitch dan Antigravity), GitHub, Supabase, Vercel (login dengan GitHub), dan satu penyedia model AI untuk OpenCode.
Docker Desktop bersifat opsional, hanya untuk mencoba image lokal. Deploy lewat GitHub tidak memerlukannya.

Buat folder kerja:

```bash
mkdir uas-web && cd uas-web
mkdir -p docs/screenshots design
```
Salin `PRD.md`, `prompt-desain.md`, `revisi-desain.md`, `prompt-frontend.md`, `prompt-backend.md`, `prompt-deploy.md` ke `docs/`, dan `AGENTS.md` ke root. Nanti semuanya dipindahkan ke proyek Laravel (langkah 7).

---

## Tugas 3–5. Google Stitch

1. Buka stitch.withgoogle.com, login dengan akun Google. Screenshot halaman proyek (**bukti Tugas 3**).
2. Buat proyek baru (mode web), tempel isi `docs/prompt-desain.md`. Jika hasilnya tidak lengkap, minta per halaman: "Buat halaman Kalender Akademik sesuai prompt tadi."
3. Revisi minimal dua kali. Pakai prompt di `docs/revisi-desain.md`. Catat tiap revisi di tabel itu dan screenshot hasilnya.
4. Screenshot **semua halaman** (beranda, kalender, berita, login, dashboard admin) (**bukti Tugas 4**).
5. Buka foto profil → **Stitch settings** → **API key** → **Create key**. Salin dan simpan di tempat aman. Screenshot halaman pengaturan dengan key **ditutup/blur** (**bukti Tugas 5**).

---

## Tugas 6. Hubungkan MCP Stitch ke Antigravity dan ekspor desain

1. Unduh dan pasang Antigravity IDE dari antigravity.google, lalu login dengan akun Google.
2. Buka folder `uas-web` sebagai workspace.
3. Buka menu panel agen → **MCP servers** → **Manage MCP servers** → **View raw config**. Tambahkan:

```json
{
  "mcpServers": {
    "stitch": {
      "serverUrl": "https://stitch.googleapis.com/mcp",
      "headers": { "X-Goog-Api-Key": "ISI_API_KEY_STITCH" }
    }
  }
}
```

   Lalu muat ulang daftar server MCP.
   Key tersimpan sebagai teks biasa di berkas konfigurasi ini. Jangan screenshot isi berkasnya dan jangan salin ke repositori.

4. Di chat agen ketik: `List my Stitch projects`. Jika proyekmu muncul, MCP berfungsi. Screenshot hasilnya (**bukti Tugas 6**).

   Jika gagal (bad request atau connection closed), laporan komunitas menyebut cara alternatif lewat proxy lokal. Ganti blok `stitch` menjadi:

```json
"stitch": {
  "command": "npx",
  "args": ["-y", "@_davideast/stitch-mcp@latest", "proxy"],
  "env": { "STITCH_API_KEY": "ISI_API_KEY_STITCH", "CI": "1" }
}
```
   Di Windows, bila `npx` tidak ditemukan, coba `npx.cmd`. Bila masih gagal, screenshot galatnya ke agen.

5. Prompt ekspor desain ke agen Antigravity:

```
Gunakan MCP Stitch. Cari proyek "Portal Universitas Negeri". Untuk setiap layar (beranda, kalender akademik, daftar berita, detail berita, login, dashboard admin), simpan kode HTML dan gambar screenshot-nya ke folder design/ di workspace ini, dengan nama berkas yang jelas (mis. design/beranda.html, design/beranda.png). Setelah selesai, tampilkan daftar berkas di design/ dan sebutkan warna utama serta font yang dipakai desain.
```
   Pastikan isi `design/` benar-benar ada (**bukti Tugas 6**).

---

## Tugas 7. OpenCode dan proyek Laravel 13

**Instal OpenCode** (pilih salah satu, lihat opencode.ai/docs bila berbeda):

```bash
npm install -g opencode-ai
opencode --version
```
Di Windows, dokumentasi OpenCode merekomendasikan WSL untuk pengalaman terbaik, tetapi instalasi native lewat npm juga didukung. Satu panduan komunitas melaporkan paket versi 2 bernama `@opencode/cli`. Pakai paket yang tertulis di halaman instalasi resmi saat kamu mengerjakan. Screenshot hasil `opencode --version` (**bukti Tugas 7**).

**Buat proyek Laravel 13:**

```bash
cd ..   # keluar dari uas-web jika perlu
composer create-project laravel/laravel:^13.0 portal-kampus
cd portal-kampus
php artisan --version     # harus Laravel Framework 13.x
npm install
npm install alpinejs
```

**Database MySQL lokal.** Buat database (Laragon: HeidiSQL, atau perintah di bawah), lalu ubah `.env`:

```bash
mysql -u root -e "CREATE DATABASE portal_kampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```
```dotenv
APP_NAME="Universitas Negeri"
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_kampus
DB_USERNAME=root
DB_PASSWORD=
```
```bash
php artisan migrate
composer run dev      # buka http://localhost:8000
```

**Pindahkan berkas dokumen** dari `uas-web` ke dalam proyek (`AGENTS.md` di root, `docs/` dan `design/` di root proyek).

**Git dan GitHub:**

```bash
git init
git add .
git commit -m "Inisialisasi proyek Laravel 13 dan dokumen"
git branch -M main
git remote add origin https://github.com/USERNAME/portal-kampus.git
git push -u origin main
```
Buat dulu repositori kosong di github.com. Atur menjadi **Public** supaya dosen bisa membukanya tanpa login. Pastikan `.env` tidak ikut (sudah ada di `.gitignore`).

**Hubungkan OpenCode:**

```bash
opencode
```
Di dalam OpenCode jalankan `/connect`, pilih penyedia (mis. OpenCode Zen, atau penyedia lain yang kamu punya), masukkan key, lalu `/models` untuk memilih model. Jalankan `/init`, lalu cek `git diff AGENTS.md`. Pertahankan aturan di `AGENTS.md` milikmu dan gabungkan bila `/init` mengubahnya.

---

## Tugas 8. Frontend

Prompt: `docs/prompt-frontend.md` (F1, F2, F3). Kirim satu per satu di OpenCode.

Setiap selesai:
1. `composer run dev`, buka halaman di browser.
2. Uji lebar 360 px (F12 → mode perangkat) dan 1366 px.
3. `git add . && git commit -m "Frontend: <bagian>"`.

Bukti: berkas `docs/prompt-frontend.md` dan screenshot halaman desktop dan mobile di `docs/screenshots/`.

---

## Tugas 9. Backend dan modul kalender akademik

Prompt: `docs/prompt-backend.md` (B1 sampai B6). Kirim berurutan.

Isi `.env` lokal untuk seeder (nilai bebas, jangan di-commit):

```dotenv
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=ganti-dengan-password-kuat
EDITOR_EMAIL=editor@contoh.test
EDITOR_PASSWORD=ganti-dengan-password-kuat
```

Perintah penting:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan route:list
```

Hal yang harus kamu pahami untuk demo:
- Alur request: route → middleware (auth, role) → controller → Form Request → model → view.
- Cara `scopeForSemester` menyaring data dan kenapa `withQueryString()` dipakai pada paginasi.
- Perbedaan admin dan editor, dan di mana 403 dihasilkan.

Bukti: `docs/prompt-backend.md`, screenshot `php artisan test` yang hijau, dan screenshot CRUD kalender.

---

## Tugas 10. Supabase

1. supabase.com → New project. Simpan **Database Password** (jangan hilang). Pilih region terdekat (mis. Singapore).
2. **Data API nonaktif:** buka Project Settings → **Data API** (di sebagian tampilan bernama API) dan matikan Data API. Aplikasi Laravel hanya memakai koneksi database langsung, jadi tabel tidak perlu terbuka lewat REST. Screenshot dashboard dan pengaturan yang menunjukkan Data API nonaktif (**bukti Tugas 10**).
3. Klik **Connect** → pilih **Session pooler**, salin connection string. Bentuknya:
   `postgresql://postgres.PROJECT_REF:PASSWORD@aws-X-REGION.pooler.supabase.com:5432/postgres`
   Bila password memuat karakter khusus, ubah dengan percent-encoding.
   Session pooler dipakai karena bekerja di jaringan IPv4 dan mendukung migration.
4. Storage → buat bucket **uploads** dengan opsi **Public**. Lalu di bagian S3 Connection catat **endpoint** dan **region**, dan buat **S3 access key** (Access Key ID dan Secret).

---

## Tugas 11. Migrasi ke PostgreSQL dan Storage

1. Jalankan prompt **D1** dan **D2** dari `docs/prompt-deploy.md`.
2. Buat berkas `.env.supabase` (jangan di-commit, tambahkan ke `.gitignore`):

```dotenv
APP_NAME="Universitas Negeri"
APP_ENV=production
APP_KEY=ISI_SAMA_DENGAN_.env_LOKAL
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_URL=postgresql://postgres.PROJECT_REF:PASSWORD@aws-X-REGION.pooler.supabase.com:5432/postgres
DB_SSLMODE=require
SESSION_DRIVER=database
CACHE_STORE=database
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=uploads
AWS_ENDPOINT=https://PROJECT_REF.storage.supabase.co/storage/v1/s3
AWS_URL=https://PROJECT_REF.supabase.co/storage/v1/object/public/uploads
AWS_USE_PATH_STYLE_ENDPOINT=true
ADMIN_EMAIL=...
ADMIN_PASSWORD=...
EDITOR_EMAIL=...
EDITOR_PASSWORD=...
```
   Salin endpoint dan region persis dari dashboard Storage bila berbeda dari contoh.

3. Migrasi dan seed ke Supabase memakai env itu:

```bash
php artisan migrate:fresh --seed --force --env=supabase
php artisan db:show --env=supabase
```
   Screenshot hasil `migrate --seed` dan **Table Editor** Supabase yang menampilkan semua tabel (**bukti Tugas 11**).
4. Uji unggah gambar: jalankan `php artisan serve --env=supabase`, login admin, unggah gambar berita, dan pastikan file muncul di bucket **uploads** dan gambar tampil di halaman publik.
5. Commit perubahan kode (bukan `.env.supabase`).

---

## Tugas 12. Deploy ke Vercel

Vercel menjalankan Laravel lewat container FrankenPHP. Panduan resmi: vercel.com/kb/guide/laravel-php-with-docker.

1. Jalankan prompt **D3** di `docs/prompt-deploy.md`, periksa hasilnya, commit dan push ke GitHub.
2. Di vercel.com → **Add New → Project** → import repositori `portal-kampus`. Biarkan root di `.`.
3. Isi **Environment Variables** (Production). Nilai rahasia isi di sini, bukan di Git:

| Variabel | Nilai |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | URL Vercel (ubah setelah deploy pertama) |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | connection string Session pooler |
| `DB_SSLMODE` | `require` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `FILESYSTEM_DISK` | `s3` |
| `AWS_*` | sama dengan `.env.supabase` |
| `LOG_CHANNEL` | `stderr` |

   Seeder admin sudah dijalankan di langkah 11, jadi variabel `ADMIN_*` tidak perlu di Vercel.
4. Klik **Deploy**. Setelah selesai, buka URL, lalu perbarui `APP_URL` dengan URL itu dan **Redeploy**.
5. Uji di internet: beranda, kalender (ganti filter), detail berita, login admin, tambah kegiatan kalender, unggah gambar, login editor lalu buka `/admin/users` (harus 403).
6. Screenshot URL Vercel, halaman publik, dan admin (**bukti Tugas 12**).

Jangan menjalankan migrasi saat container start. Migrasi dijalankan dari komputermu (langkah 11).

---

## Pengumpulan (Edlink, 29 Desember)

Satu tempat berisi empat hal:
1. Tautan project online (Vercel).
2. Tautan GitHub (public), berisi kode, `docs/`, `design/`, dan `AGENTS.md`.
3. `Laporan_UAS_WEB_NAMA_NIM.pdf` (dari template laporan).
4. Tautan video YouTube 5–8 menit (unlisted atau public).

Akun admin uji dikirim terpisah (pesan atau kolom khusus di Edlink), bukan di repositori atau laporan.

Soal menyebut `libraries.txt`, rangkaian (diagram), dan simulasi yang tampak seperti sisa soal lain. Tanyakan ke dosen. Untuk amannya, buat `libraries.txt` berisi hasil `composer show --direct` dan `npm ls --depth=0`, dan sertakan ERD di laporan.

### Kerangka video (5–8 menit)

| Menit | Isi |
|---|---|
| 0:00–0:30 | Perkenalan: nama, NIM, project 1 |
| 0:30–1:30 | PRD dan desain Stitch (tampilkan revisi) |
| 1:30–2:30 | Alur kerja agen: MCP, OpenCode, prompt, satu kesalahan agen dan perbaikannya |
| 2:30–4:00 | Demo publik di URL Vercel: beranda, filter kalender |
| 4:00–5:30 | Demo admin: login, CRUD kalender, validasi, unggah gambar, editor ditolak (403) |
| 5:30–6:30 | Kode: model, scope filter, middleware role, satu feature test |
| 6:30–7:30 | Supabase dan deploy, penutup |

---

## Pertanyaan yang mungkin muncul saat demo

- Kenapa memakai session pooler dan bukan koneksi langsung?
- Bagaimana filter semester bekerja dari URL sampai query?
- Di mana validasi dilakukan, dan mengapa tidak cukup di sisi klien?
- Bagaimana editor dicegah mengakses manajemen pengguna?
- Mengapa gambar di Supabase Storage, bukan di folder `storage` Vercel? (filesystem container tidak permanen)
- Mengapa `SESSION_DRIVER=database`? (banyak instance, tidak berbagi file)
- Apa yang salah dari output agen dan bagaimana kamu menemukannya?

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `php` bukan 8.3+ | Pilih versi PHP baru di Laragon / Herd, buka terminal baru |
| Vite error saat `composer run dev` | `npm install`, lalu jalankan lagi |
| MCP Stitch gagal | Cek key, coba konfigurasi proxy di Tugas 6, restart Antigravity |
| `could not find driver` (pgsql) | Aktifkan `pdo_pgsql` di `php.ini` lokal. Di Docker, pastikan `pdo_pgsql` ada di `install-php-extensions` |
| Koneksi Supabase timeout | Pakai Session pooler (bukan direct), `DB_SSLMODE=require` |
| Prepared statement error | Kamu memakai transaction pooler (port 6543). Ganti ke session pooler (5432) |
| Vercel 502 | Pastikan `Caddyfile` memakai `:{$PORT:80}` |
| "No application encryption key" | Tambahkan `APP_KEY` di Vercel, lalu redeploy |
| CSS tidak tampil di Vercel | Pastikan stage Node di Dockerfile menjalankan `npm run build` dan `public/build` disalin |
| Gambar 403 / tidak tampil | Bucket harus **Public**, dan `AWS_URL` benar |
| Opsi container tidak tersedia di akun Vercel | Cek dokumentasi Vercel terbaru. Ada paket komunitas `revolution/laravel-vercel-installer` (runtime vercel-php) sebagai cadangan, tapi belum kuuji untuk Laravel 13 |

## Checklist akhir

- [ ] `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`
- [ ] Screenshot Stitch (akun, semua halaman, revisi) dan API key disamarkan
- [ ] `design/` terisi dan screenshot daftar proyek MCP
- [ ] `opencode --version`, repositori Git di GitHub (public)
- [ ] Prompt frontend dan backend, screenshot desktop dan mobile
- [ ] `php artisan test` hijau (minimal 5 test termasuk 403 editor)
- [ ] Supabase: Data API nonaktif, tabel di Table Editor, `migrate --seed`
- [ ] Gambar di Supabase Storage
- [ ] URL Vercel berfungsi (publik dan admin), akun uji dikirim terpisah
- [ ] Tidak ada `.env`, key, atau password di GitHub
- [ ] Laporan PDF, video YouTube, semua tautan terkumpul di Edlink
