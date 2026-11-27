<?php
require __DIR__ . '/includes/auth.php';
$pageTitle = 'Tentang & Bantuan';
require __DIR__ . '/includes/header.php';
?>
<main class="landing" style="padding:40px 6vw 60px">
  <div class="page-heading">
    <div>
      <p class="eyebrow">TENTANG SISTEM</p>
      <h1>Smart Lecturer Finder</h1>
      <p class="muted">Sistem navigasi dan pencarian lokasi meja dosen di lingkungan Institut Asia Malang.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/login.php')) ?>">Masuk ke Aplikasi <span>↗</span></a>
  </div>

  <div class="entity-grid" style="margin-bottom:24px">
    <article class="panel">
      <p class="eyebrow">01 · PENCARIAN TERPADU</p>
      <h2>Nama, Kode &amp; Bidang</h2>
      <p class="muted">Mahasiswa dapat menyaring dosen berdasarkan gedung, lantai, bidang keahlian, status kehadiran, dan status kesibukan secara langsung.</p>
    </article>
    <article class="panel">
      <p class="eyebrow">02 · DENAH 2D &amp; MODEL 3D</p>
      <h2>Visualisasi Ruang &amp; Meja</h2>
      <p class="muted">Menampilkan posisi gedung, lantai, ruangan, serta meja dosen dalam denah SVG interaktif dan model WebGL 3D.</p>
    </article>
    <article class="panel">
      <p class="eyebrow">03 · SIMULASI &amp; SIAP IoT</p>
      <h2>Navigasi Bertahap</h2>
      <p class="muted">Menggunakan data simulasi kampus dengan graf rute antar gedung dan arsitektur siap integrasi QR Code, BLE Beacon, Wi-Fi, dan IoT.</p>
    </article>
  </div>

  <div class="panel help-list" id="bantuan">
    <p class="eyebrow">PANDUAN PENGGUNAAN</p>
    <h2>Bagaimana cara menemukan dosen?</h2>
    <p>Masuk sebagai mahasiswa (atau daftar akun baru), buka menu <b>Cari Dosen</b>, lalu klik <b>Profil</b>, <b>3D</b>, atau <b>Navigasi</b> pada kartu dosen untuk diarahkan sampai ke meja tujuan.</p>

    <h2>Apakah posisi GPS langsung membaca lantai ruangan?</h2>
    <p>Tidak. GPS membantu estimasi area luar ruang. Penentuan posisi indoor presisi membutuhkan titik pindai QR Code, BLE Beacon, Wi-Fi positioning, atau sensor IoT. Saat ini sistem menyediakan mode simulasi interaktif serta QR checkpoint simulasi.</p>

    <h2 id="privasi">Kebijakan Privasi Data</h2>
    <p>Data lokasi perangkat (GPS) hanya diproses secara lokal di browser atas izin pengguna untuk memetakan posisi perkiraan pada peta simulasi dan tidak dibagikan ke pihak eksternal.</p>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
