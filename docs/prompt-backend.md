# Prompt backend (Tugas 9)

Kirim berurutan. Setelah tiap bagian: jalankan `php artisan test`, cek hasilnya sendiri, lalu commit.

## B1. Migration, model, factory, seeder

```
Peran: kamu back-end developer Laravel 13.
Konteks: baca AGENTS.md dan docs/PRD.md. Database lokal MySQL, nanti pindah ke PostgreSQL, jadi kode harus netral terhadap database.
Tugas:
1. Tambah kolom role (string, default 'editor') pada tabel users.
2. Buat migration, model, dan factory untuk: news, announcements, study_programs, facilities, pages, academic_events sesuai kolom di docs/PRD.md.
3. Gunakan string untuk semester dan category (jangan enum database). Slug unik dengan index. is_published boolean. Tambahkan index pada academic_events (academic_year, semester, start_date).
4. Buat seeder: satu admin dan satu editor (email dan password diambil dari env ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD, jangan di-hardcode), contoh isi untuk semua tabel, dan minimal 12 kegiatan kalender untuk dua tahun akademik.
Batasan: tanpa SQL mentah, casting tipe di model, $fillable terdefinisi.
Selesai bila: php artisan migrate:fresh --seed sukses.
```

## B2. Autentikasi dan role

```
Tugas:
1. Buat login dan logout berbasis session dengan Blade (tanpa starter kit), form login mengikuti design/, validasi lewat Form Request, dan throttle login.
2. Buat middleware EnsureRole (alias 'role') yang menolak dengan 403 bila role tidak sesuai. Daftarkan di bootstrap/app.php.
3. Grup route /admin dengan middleware auth. Admin boleh semua modul. Editor hanya berita, pengumuman, dan kalender akademik. Manajemen pengguna, program studi, fasilitas, dan halaman hanya admin.
4. Buat layout admin (sidebar, navbar, flash message) mengikuti design/. Menu yang tidak boleh diakses tidak tampil untuk editor.
Selesai bila: editor yang membuka /admin/users mendapat 403.
```

## B3. CRUD konten admin

```
Tugas: buat CRUD admin (index berpaginasi 10 data, create, edit, delete dengan konfirmasi Alpine) untuk: news, announcements, study_programs, facilities, pages, users.
Aturan: Form Request per modul, slug dibuat otomatis dari judul dan dijamin unik (tambah sufiks bila bentrok), unggah gambar (jpg/png/webp, maks 2 MB) lewat Storage facade pada disk default, gambar lama dihapus saat diganti. Tampilkan pesan galat validasi dalam bahasa Indonesia.
Selesai bila: seluruh CRUD berjalan dan gambar tampil di halaman publik.
```

## B4. Modul khusus kalender akademik

```
Tugas: buat modul kalender akademik.
Admin dan editor: CRUD academic_events dengan validasi: title wajib, end_date >= start_date, academic_year berformat YYYY/YYYY dan tahun kedua = tahun pertama + 1, semester in:ganjil,genap, category in:krs,kuliah,uts,uas,libur,lainnya.
Publik: halaman /kalender-akademik membaca database. Filter tahun akademik dan semester lewat query string, default tahun akademik terbaru dan semester ganjil. Hanya tampilkan is_published = true, urut start_date. Buat query scope di model (misal scopePublished, scopeForSemester). Dropdown tahun akademik diisi dari data (distinct) yang terbit. Paginasi dengan withQueryString().
Selesai bila: mengganti filter mengubah hasil dan tautan paginasi mempertahankan filter. Jelaskan query yang dihasilkan.
```

## B5. Halaman publik memakai database

```
Tugas: ganti data dummy di halaman publik dengan data dari database. Hanya konten terbit yang tampil. Gunakan eager loading bila perlu, paginasi pada daftar berita dan pengumuman, route model binding memakai slug, dan 404 untuk slug yang tidak ada.
Selesai bila: tidak ada data dummy tersisa (cari dengan grep).
```

## B6. Feature test

```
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
