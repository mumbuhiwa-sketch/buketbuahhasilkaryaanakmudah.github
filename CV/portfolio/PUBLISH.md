# Panduan publikasi CV online

## 1. Siapkan nama dan foto

1. Buka `admin-edit.html`.
2. Isi nama pada bagian **01 / Identitas Saya**.
3. Pilih foto pada kolom **Foto profil**.
4. Klik **Simpan Identitas**.
5. Klik **Preview Website**.

Foto pada editor lokal disimpan di browser. Untuk website publik, foto sebaiknya disimpan sebagai file di folder `assets/` atau di storage hosting agar bisa dipakai semua pengunjung.

## 2. Upload website ke internet

Website ini dapat berjalan sebagai preview lokal, tetapi agar perubahan admin terlihat di HP/perangkat lain, gunakan hosting yang menjalankan PHP. Upload seluruh isi folder `portfolio` ke hosting cPanel/PHP. File penting yang harus ada di folder publik:

- `index.html`
- `css/style.css`
- `js/data.js`
- `js/main.js`
- `js/file-storage.js`
- `api.php`
- folder gambar atau `assets/`

`api.php` menyimpan data bersama di server pada `portfolio-data.json` dan file upload pada folder `uploads/`. Pastikan folder `portfolio` dan `uploads` dapat ditulis oleh PHP. Setelah admin menyimpan data, halaman pada perangkat lain akan mengambil data dari server yang sama.

GitHub Pages, Cloudflare Pages, dan hosting static lainnya tidak dapat menjalankan `api.php`, sehingga tidak dapat menyimpan perubahan admin lintas perangkat tanpa layanan backend seperti Supabase atau Firebase.

## 3. Agar muncul di Google

1. Gunakan domain publik, misalnya `https://namakamu.com`.
2. Pastikan `index.html` bisa dibuka tanpa login.
3. Daftarkan domain di Google Search Console.
4. Verifikasi kepemilikan domain.
5. Kirim URL utama melalui URL Inspection dan minta indexing.
6. Gunakan nama asli, profesi, kota, dan deskripsi yang relevan di title dan description.

Google tidak menjamin website langsung muncul atau berada di posisi pertama. Indexing biasanya membutuhkan waktu dan kualitas konten, kecepatan, mobile-friendly, serta reputasi website ikut memengaruhi hasil.

## 4. Agar hanya pemilik yang bisa mengedit

Editor `admin-edit.html` saat ini hanya untuk preview lokal dan tidak boleh dianggap sebagai login aman. Untuk website online diperlukan:

- halaman login dengan password di server;
- database untuk profile, proyek, skill, dan sertifikat;
- upload foto ke storage/server;
- session atau token admin;
- proteksi CSRF, validasi input, dan HTTPS.

GitHub Pages cocok untuk halaman publik static, tetapi tidak menjalankan PHP/database/login server. Untuk fitur admin sungguhan gunakan hosting PHP + MySQL, Laravel, WordPress headless, Supabase, Firebase, atau backend Node.js.
