<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
$pageTitle = 'Bantuan';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">HELP CENTER</p>
        <h1>Bantuan</h1>
        <p class="muted">Panduan singkat menggunakan Smart Lecturer Finder.</p>
      </div>
    </div>
    <div class="panel help-list">
      <h2>Bagaimana cara mencari dan menuju meja dosen?</h2>
      <p>Buka menu <b>Cari Dosen</b>, gunakan kotak pencarian atau filter gedung/lantai/status, lalu pilih <b>Navigasi →</b> untuk membuka Peta Kampus, <b>Denah 2D</b> untuk rute dalam ruangan, atau <b>3D</b> untuk melihat miniatur interaktif ruangan.</p>

      <h2>Bagaimana cara menentukan lokasi awal saya?</h2>
      <p>Gunakan menu <b>Lokasi Saya</b> untuk memilih gedung, lantai, dan area simulasi (atau pilih QR Checkpoint simulasi). Posisi tersebut akan otomatis dipakai saat Anda membuka <b>Peta Kampus</b>.</p>

      <h2>Apakah lokasi indoor GPS sudah akurat?</h2>
      <p>Belum. GPS hanya memetakan koordinat luar ruang. Penentuan posisi indoor presisi membutuhkan QR Code, BLE Beacon, Wi-Fi positioning, atau sensor IoT yang sudah disiapkan rancangannya di database dan menu Lokasi Saya.</p>

      <h2>Apa arti status Sibuk?</h2>
      <p>Status kesibukan (<i>Tersedia / Sibuk</i>) terpisah dari status kehadiran (<i>Hadir / Tidak hadir</i>). Dosen dapat berstatus <b>Hadir</b> sekaligus <b>Sibuk</b> dan lokasi mejanya tetap dapat ditemukan.</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
