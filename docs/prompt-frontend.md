# Prompt frontend (Tugas 8)

Jalankan di OpenCode dari folder proyek Laravel. Kirim satu per satu, tunggu selesai, periksa di browser (`composer run dev`), lalu commit.

## F1. Layout dan komponen dasar

```
Peran: kamu front-end developer Laravel.
Konteks: baca AGENTS.md, docs/PRD.md, dan semua berkas di folder design/ (HTML hasil ekspor Stitch). Stack: Laravel 13, Blade, Tailwind CSS (via Vite), Alpine.js.
Tugas:
1. Pasang Alpine.js lewat npm dan import di resources/js/app.js.
2. Buat layout resources/views/layouts/public.blade.php (navbar responsif dengan menu mobile memakai Alpine, slot konten, footer) mengikuti design/.
3. Buat komponen Blade di resources/views/components: news-card, announcement-item, event-card, section-title, pagination bergaya Tailwind.
4. Ambil warna dan font dari design/ dan simpan sebagai token di CSS Tailwind (@theme).
Batasan: tanpa CDN, hanya utility Tailwind, tidak ada logika bisnis di Blade, teks berbahasa Indonesia.
Selesai bila: npm run build sukses dan layout tampil benar di 360 px dan 1366 px.
Setelah selesai, jelaskan berkas yang dibuat dan alasannya.
```

## F2. Halaman publik dengan data dummy

```
Tugas: buat halaman publik berikut sesuai design/, memakai data dummy (array di controller) dulu karena database belum ada:
- Beranda: hero, sambutan, 3 berita terbaru, pengumuman, visi-misi, program studi, fasilitas.
- /berita dan /berita/{slug}
- /pengumuman dan /pengumuman/{slug}
- /kalender-akademik dengan filter tahun akademik dan semester (ganjil/genap) lewat query string, daftar kegiatan berurut tanggal mulai, label warna per kategori, dan tampilan kosong bila tidak ada data.
Batasan: controller tipis, view memakai komponen dari F1, link memakai route() bernama.
Selesai bila: semua halaman terbuka tanpa galat dan filter kalender mengubah daftar.
```

## F3. Responsif dan kerapian

```
Tugas: periksa semua halaman publik pada lebar 360 px dan 1366 px. Perbaiki teks terpotong, overflow horizontal, gambar tidak proporsional, dan target sentuh di bawah 44 px. Pastikan setiap gambar punya atribut alt dan heading berurutan (satu h1 per halaman).
Selesai bila: tidak ada scroll horizontal pada 360 px. Laporkan daftar perbaikan yang dilakukan.
```
