# Smart Lecturer Finder – Institut Asia Malang

Prototype full-stack PHP untuk pencarian lokasi meja dosen. Seluruh alur demo sudah dapat dicoba tanpa database: login multi-role, pencarian/filter, detail dosen, denah SVG interaktif, rute berbeda per meja, dan dashboard role.

## Menjalankan

1. Salin folder ke `C:/xampp/htdocs/smart-lecturer-finder` atau buat virtual host ke folder ini.
2. Jalankan Apache di XAMPP.
3. Buka `http://localhost/smart-lecturer-finder/`.
4. Untuk mode produksi, impor `database/smart_lecturer_finder.sql` melalui phpMyAdmin lalu sambungkan query pada `includes/data.php` ke `config/database.php` menggunakan PDO prepared statements.

## Akun demo

- Mahasiswa: `mahasiswa@asia.ac.id` / `mahasiswa123`
- Dosen: `dosen@asia.ac.id` / `dosen123`
- Admin: `admin@asia.ac.id` / `admin123`

Data demo sengaja fiktif dan tidak merepresentasikan dosen asli. Logo resmi belum disertakan; letakkan file pengguna di `assets/images/logo-institut-asia.png` dan `assets/images/logo-teknik-informatika.png`, lalu ganti blok `brand-mark` pada header.

## Fitur utama

- Pencarian langsung berdasarkan nama/kode dan filter bidang.
- Denah SVG dengan 24 desk, klik meja, zoom, reset, target highlight, dan rute dinamis dari pintu masuk.
- Peta kampus simulasi di `/mahasiswa/campus-map.php` dengan Gedung A–D, marker Lokasi Saya, pilihan gedung/lantai/area, rute antar gedung, perpindahan lantai, estimasi simulasi, GPS opsional, dan lanjutan ke denah ruang dosen.
- Rute menuju A1, B3, D4, dan meja lain berubah sesuai tujuan; jalur memakai titik koridor aman, tidak melintasi area meja.
- Dashboard mahasiswa, portal dosen, dan dashboard admin.
- SQL MySQL dengan foreign key, unique desk per room, status kehadiran/kesibukan terpisah, riwayat pencarian, dan activity logs.
- Arsitektur lokasi nyata disiapkan melalui sumber `simulation`, `gps`, `qr`, `ble`, `wifi`, dan `iot`; sistem tidak mengklaim posisi indoor nyata tanpa perangkat.

## Pengembangan tahap Smart Campus

Halaman mahasiswa tambahan tersedia melalui sidebar pada halaman baru:

- Lokasi Saya: lokasi simulasi gedung/lantai/area dan deteksi GPS luar ruang dengan penjelasan batasan indoor.
- Daftar Gedung, Lantai, dan Ruangan: direktori simulasi yang terhubung ke denah 3D.
- Denah 3D: model WebGL interaktif dengan drag orbit, zoom, tampilan atas, isometrik, reset kamera, serta highlight meja tujuan.
- Jadwal Dosen, Riwayat Pencarian, Profil Saya, dan Bantuan.

Semua data lokasi baru tetap simulasi dan tidak menyatakan kondisi fisik Institut Asia Malang. Model 3D memakai Three.js dari CDN saat browser memiliki akses jaringan; data ruangan dan meja tetap dapat dipindahkan ke konfigurasi admin/GLTF pada tahap berikutnya.

## Checklist pengujian manual

Login ketiga role, cari dosen tidak ditemukan, filter bidang, buka detail, uji denah untuk A1/B3/D4, zoom/reset, cek pembatasan role, filter tabel admin, dan cek layout pada Chrome mobile emulation.

Penyempurnaan lanjutan:

- Pencarian utama di `mahasiswa/search.php` mendukung filter nama/kode, bidang keahlian, gedung, lantai, kehadiran, dan kesibukan.
- Kartu hasil menampilkan gedung, lantai, nomor ruang, meja, waktu pembaruan, tautan profil, 3D, dan navigasi.
- Admin dapat mengelola ruangan simulasi melalui `admin/locations.php`.
- Dosen dapat mengubah status kehadiran dan kesibukannya sendiri melalui `dosen/status.php`.
- SQL menambahkan relasi lokasi ruangan ke gedung dan lantai tanpa menghapus data lama.
