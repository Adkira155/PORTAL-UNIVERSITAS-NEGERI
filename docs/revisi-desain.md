# Revisi desain Stitch

Isi tabel ini setiap kali kamu merevisi desain. Satu baris per prompt revisi.

| No | Prompt revisi | Hasil / perubahan | Screenshot |
|----|---------------|-------------------|------------|
| 1 | Buat filter tahun akademik dan semester di halaman Kalender Akademik lebih menonjol (di atas daftar, tombol besar Ganjil/Genap). Di mobile, ubah daftar kegiatan menjadi kartu bertumpuk. | Panel **Filter Jadwal Akademik** ditempatkan menonjol di atas daftar dengan dropdown Tahun Akademik serta tombol toggle besar **Ganjil**/**Genap**, dan tampilan kegiatan di mobile berubah menjadi kartu bertumpuk (daftar terpadu di desktop). | revisi1.png |
| 2 | Samakan navbar dan footer di semua halaman. Perbesar kontras teks dan pastikan tombol berukuran minimal 44 px. | Navbar sticky (`h-16`) dan footer (Tautan Akademik & Kontak Resmi) sudah seragam di semua halaman; kontras teks diperjelas dengan warna `on-surface` (`#14181F`) di atas latar terang serta ukuran tombol/area klik minimal tinggi 44 px. | revisi2.png |
| 3 (opsional) | Pada dashboard admin, tambahkan badge status Terbit/Draf dan kolom aksi Ubah/Hapus pada tabel kalender. | Tabel `academic_events` di dashboard admin menampilkan badge status **Terbit**/**Draf** beserta kolom aksi **Ubah** dan **Hapus** di setiap baris data. | revisi3.png |