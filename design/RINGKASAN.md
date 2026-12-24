# Ringkasan Desain Layar (`design/`)

Dokumen ini merangkum struktur dan token desain dari 6 berkas HTML di folder `design/` untuk acuan pengembangan frontend.

---

## Token Desain Bersama (Tailwind Config)

### Warna Utama (Hex)
- **Primary:** `#1E56A0` (`on-primary`: `#FFFFFF`, `primary-hover`: `#164480`, `primary-container`: `#D6E3FF`, `on-primary-container`: `#001B3E`)
- **Charcoal & Secondary:** `charcoal` `#2D343E` (`on-charcoal`: `#FFFFFF`, `charcoal-soft`: `#3F4852`), `secondary` `#424A54` (`secondary-container`: `#EBF1FA`, `on-secondary-container`: `#1E252D`)
- **Background & Surface:** `background`/`surface` `#FFFFFF`, `on-background`/`on-surface` `#14181F`, `on-surface-variant` `#333B46`
- **Surface Container:** `lowest` `#FFFFFF`, `low` `#F5F8FC`, `default` `#EBF1FA`, `high` `#E0E8F5`
- **Outline:** `outline` `#5D636E`, `outline-variant` `#D5DCE6`
- **Status:** `success` `#166534` (`container` `#DCFCE7`), `warning` `#92400E` (`container` `#FEF3C7`), `error` `#BA1A1A` (`container` `#FFDAD6`)

### Font yang Dipakai
- **Display & Headline:** `"Red Hat Text", sans-serif`
- **Title, Body & Label:** `"Instrument Sans", sans-serif`
- **Mono:** `"Spline Sans Mono", monospace`
- **Ikon:** `Material Symbols Outlined`

### Ukuran Heading & Tipografi Utama
- `display-lg`: `44px` (line-height `52px`, weight `700`) / `display-lg-mobile`: `28px` (line-height `36px`, weight `700`)
- `headline-lg`: `32px` (line-height `40px`, weight `700`)
- `headline-md`: `24px` (line-height `32px`, weight `600`)
- `headline-sm`: `20px` (line-height `28px`, weight `600`)
- `title-lg`: `18px` (`26px`, `600`) | `title-md`: `16px` (`24px`, `600`)
- `body-lg`: `16px` (`26px`, `400`) | `body-md`: `14px` (`22px`, `400`) | `body-sm`: `13px` (`20px`, `400`)
- `label-lg`: `14px` (`20px`, `600`) | `label-md`: `12px` (`16px`, `600`) | `mono-sm`: `13px` (`18px`, `500`)

### Spasi Utama (`spacing` & `borderRadius`)
- **Gutter:** `xs` `4px`, `sm` `8px`, `md` `16px`, `lg` `24px`, `xl` `32px`
- **Section & Margin:** `section-sm` `40px`, `section-lg` `64px`, `page-margin` `16px`
- **Radius:** `sm` `4px`, `DEFAULT`/`md` `8px`, `lg` `12px`, `xl` `16px`, `full` `9999px`

---

## 1. Beranda (`design/beranda.html`)
**Judul Dokumen:** `Beranda — Universitas Negeri`

### Daftar Bagian (Atas ke Bawah)
1. **Navbar (`header`) & Mobile Menu Drawer** — Sticky top bar (`h-16`), logo/identitas kampus, navigasi desktop, tombol aksi admin, dan drawer menu mobile.
2. **Hero Section** — Badge akreditasi, judul utama (`H1`), deskripsi singkat, dua tombol CTA, dan ilustrasi kampus.
3. **Sambutan Rektor** — Foto dan sambutan rektor (`H2`).
4. **Berita Terbaru & Pengumuman Resmi** — Grid 3 kartu berita terbaru (`H2`) + panel samping Pengumuman Resmi (`H3`).
5. **Visi & Misi** — Pernyataan visi (`H2`) dan Pilar Tri Dharma Perguruan Tinggi (`H3`).
6. **Program Studi & Fakultas** — Daftar fakultas unggulan (`H2` + 4 kartu `H3`).
7. **Fasilitas Kampus** — Fasilitas penunjang akademik (`H2` + 4 kartu `H3`).
8. **Footer (`footer`)** — Alamat kampus, Tautan Akademik, Kontak Resmi, dan hak cipta.

### Teks-Teks Pokok
- **Brand:** `Universitas Negeri` — `Unggul & Berintegritas`
- **Menu Navbar:** `Beranda` (aktif), `Kalender Akademik`, `Berita`, `Program Studi`, `Fasilitas`
- **Tombol/CTA:** `Login Admin`, `Lihat Kalender Akademik`, `Jelajahi Program Studi`, `Lihat Semua Berita`
- **Heading Utama (`H1`):** `Membangun Generasi Cendekia, Inovatif, dan Berdaya Saing Global`
- **Sub-heading (`H2`/`H3`):**
  - `Melangkah Bersama Menuju Kampus Riset Kelas Dunia`
  - `Berita Terbaru` & `Pengumuman Resmi`
  - `Menjadi perguruan tinggi rujukan nasional yang unggul dalam riset, teknologi, dan pemberdayaan masyarakat pada tahun 2035.` (`Pilar Tri Dharma Perguruan Tinggi`)
  - `Program Studi & Fakultas` (`Fakultas Teknik`, `Fakultas Ilmu Komputer`, `Fakultas Ekonomi & Bisnis`, `Fakultas Sains & Kesehatan`)
  - `Fasilitas Penunjang Akademik Modern` (`Perpustakaan Pusat 24 Jam`, `Laboratorium Terpadu`, `Jaringan Kampus Terintegrasi`, `Gelanggang Olahraga & Klinik`)
- **Footer:** `Tautan Akademik` (`Kalender Akademik`, `Berita & Pengumuman`, `Portal Admin`), `Kontak Resmi` (`humas@universitasnegeri.ac.id`, `(021) 786-4000`), `© 2026 Universitas Negeri. Hak Cipta Dilindungi.`

---

## 2. Kalender Akademik (`design/kalender-akademik.html`)
**Judul Dokumen:** `Kalender Akademik — Universitas Negeri`

### Daftar Bagian (Atas ke Bawah)
1. **Navbar (`header`) & Mobile Menu Drawer** — Konsisten dengan Beranda (`Kalender Akademik` aktif).
2. **Page Header** — Judul halaman (`H1`) dan deskripsi singkat halaman kalender akademik.
3. **Filter Bar Menonjol** — Panel filter jadwal akademik (`H2`), pemilih Tahun Akademik, toggle semester, dan tombol simulasi empty state.
4. **Daftar Kegiatan & Tampilan Kosong (Empty State)** — Daftar jadwal akademik (kartu bertumpuk di mobile, daftar terpadu di desktop, dirender JS) serta state kosong (`H2`).
5. **Footer (`footer`)** — Konsisten dengan Beranda.

### Teks-Teks Pokok
- **Menu Navbar:** `Beranda`, `Kalender Akademik` (aktif), `Berita`, `Program Studi`, `Fasilitas`, `Login Admin`
- **Heading Utama (`H1`):** `Kalender Akademik`
- **Sub-heading (`H2`):** `Filter Jadwal Akademik`, `Belum Ada Kegiatan Akademik` (empty state)
- **Label Filter & Tombol:**
  - Label select: `Tahun Akademik` (`2026/2027`, `2025/2026`, `2024/2025 (Belum tersedia)`)
  - Tombol semester: `Ganjil`, `Genap`
  - Tombol aksi/simulasi: `Simulasi Data Kosong`, `Atur Ulang Filter`

---

## 3. Daftar Berita (`design/daftar_berita.html`)
**Judul Dokumen:** `Berita — Universitas Negeri`
- **Struktur:** Navbar (konsisten, `Berita` aktif) → Page Header (`H1`: `Berita Terbaru`) → Grid kartu berita (gambar, tanggal, judul, ringkasan, tautan detail) → Paginasi Tailwind → Footer.
- **Catatan:** Mengacu token warna dan font yang sama dengan Beranda.

---

## 4. Detail Berita (`design/detail_berita.html`)
**Judul Dokumen:** `Detail Berita — Universitas Negeri`
- **Struktur:** Navbar (`Berita` aktif) → Breadcrumb (`Beranda / Berita / Judul`) → Header artikel (`H1`, tanggal terbit, penulis/kategori) → Gambar utama → Konten artikel (`body-lg`) → Tombol kembali ke daftar berita → Footer.

---

## 5. Login Admin (`design/login_admin.html`)
**Judul Dokumen:** `Login Admin — Universitas Negeri`
- **Struktur:** Kartu login terpusat di latar `surface-container-low` (`#F5F8FC`), logo & nama `Universitas Negeri`, input Email & Password, tombol `Masuk` (`primary` `#1E56A0`, min. tinggi `44px`), tautan kembali ke Beranda.

---

## 6. Dashboard Admin Kalender Akademik (`design/dashboard_admin_kalender_akademik.html`)
**Judul Dokumen:** `Dashboard Admin — Kalender Akademik`
- **Struktur:** Sidebar navigasi (Menu admin: Dashboard, Berita, Pengumuman, Kalender Akademik aktif, Program Studi, Fasilitas, Halaman, Manajemen Pengguna) + Topbar (nama user & Logout) → Header halaman & tombol `Tambah Kegiatan` → Tabel `academic_events` (Kolom: Judul, Tahun Akademik, Semester, Tanggal, Kategori, Status `Terbit`/`Draf`, Aksi `Ubah`/`Hapus`) → Form tambah/ubah kegiatan.