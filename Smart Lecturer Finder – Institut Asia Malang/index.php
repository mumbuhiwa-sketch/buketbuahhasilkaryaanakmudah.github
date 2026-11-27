<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';

$lecturers = demo_lecturers();
$buildings = demo_buildings();
$rooms = demo_rooms();
$user = current_user();
$ctaHref = $user ? dashboard_path_for_role((string)$user['role']) : '/login.php';
$ctaLabel = $user ? 'Buka dashboard' : 'Mulai cari dosen';

$pageTitle = 'Temukan dosen tanpa tersesat';
require __DIR__ . '/includes/header.php';
?>
<main class="landing">
  <section class="hero">
    <div class="hero-copy reveal">
      <p class="eyebrow"><i></i> CAMPUS NAVIGATION SYSTEM</p>
      <h1>Temukan dosen.<br><em>Lebih cepat.</em></h1>
      <p class="hero-text">Peta digital interaktif dan model 3D untuk membantu mahasiswa menemukan gedung, lantai, ruangan, dan meja dosen di Institut Asia Malang.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= e(url($ctaHref)) ?>"><?= e($ctaLabel) ?> <span>↗</span></a>
        <a class="text-link" href="#cara">Lihat cara kerja <span>↓</span></a>
      </div>
      <div class="trust-row">
        <span><strong><?= count($lecturers) ?></strong> dosen terdata</span>
        <span><strong><?= count($buildings) ?></strong> gedung kampus</span>
        <span><strong><?= count($rooms) ?></strong> ruangan simulasi</span>
      </div>
    </div>
    <div class="hero-map reveal delay-2">
      <div class="map-topline">
        <span><i class="live-dot"></i> LIVE FLOOR MAP</span>
        <span>R-201 / RUANG DOSEN</span>
      </div>
      <div class="mini-map">
        <div class="mini-door">ENTRANCE</div>
        <div class="mini-grid">
          <?php foreach (range(1, 24) as $i):
            $code = chr(64 + (int)ceil($i / 4)) . (($i - 1) % 4 + 1);
          ?>
            <span class="mini-desk <?= $code === 'C2' ? 'active' : '' ?>"><?= $code ?></span>
          <?php endforeach; ?>
        </div>
        <div class="mini-route"></div>
        <div class="mini-label label-a">A</div>
        <div class="mini-label label-b">B</div>
        <div class="mini-label label-c">C</div>
        <div class="mini-label label-d">D</div>
        <div class="mini-label label-e">E</div>
        <div class="mini-label label-f">F</div>
      </div>
      <div class="map-caption">
        <span>● Rute aktif ke meja C2</span>
        <span>ZOOM 1.0×</span>
      </div>
    </div>
  </section>

  <section class="feature-strip">
    <div>
      <span class="feature-num">01</span>
      <h3>Cari</h3>
      <p>Ketik nama, kode dosen, bidang keahlian, gedung, atau lantai.</p>
    </div>
    <div>
      <span class="feature-num">02</span>
      <h3>Pilih</h3>
      <p>Periksa status kehadiran, kesibukan, jadwal, serta lokasi ruang dan meja.</p>
    </div>
    <div>
      <span class="feature-num">03</span>
      <h3>Navigasi</h3>
      <p>Ikuti rute antar gedung, denah 2D lorong aman, dan pratinjau interior 3D.</p>
    </div>
  </section>

  <section id="cara" class="intro-section">
    <div>
      <p class="eyebrow">DIBUAT UNTUK KAMPUS YANG BERGERAK</p>
      <h2>Orientasi ruang,<br><em>tanpa bertanya.</em></h2>
    </div>
    <p>Smart Lecturer Finder mengubah denah kampus dan ruangan yang kompleks menjadi petunjuk langkah demi langkah. Satu pencarian, satu rute jelas, langsung sampai ke meja dosen yang tepat.</p>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
