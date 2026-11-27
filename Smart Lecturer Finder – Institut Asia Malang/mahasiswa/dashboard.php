<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$lecturers = demo_lecturers();
$rooms = demo_rooms();
$history = array_slice(user_search_history($_SESSION['user']['email']), 0, 5);
$myLoc = $_SESSION['my_location'] ?? ['building' => 'A', 'floor' => 1, 'area' => 'entrance', 'source' => 'simulation', 'updated' => 'Baru saja'];
$myBuilding = building_by_code($myLoc['building']) ?? ['name' => 'Gedung A'];

$pageTitle = 'Dashboard mahasiswa';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SELAMAT DATANG KEMBALI</p>
        <h1>Halo, <?= e($_SESSION['user']['name']) ?>.</h1>
        <p class="muted">Lokasi awal aktif: <b><?= e($myBuilding['name']) ?></b> · Lantai <?= (int)$myLoc['floor'] ?>. Siap menemukan dosen hari ini?</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="<?= e(url('/mahasiswa/campus-map.php')) ?>" class="btn btn-light">Peta kampus</a>
        <a href="<?= e(url('/mahasiswa/search.php')) ?>" class="btn btn-primary">Cari dosen <span>↗</span></a>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-icon blue">⌘</span>
        <small>DOSEN TERDAFTAR</small>
        <strong><?= count($lecturers) ?></strong>
        <span class="stat-note">Tersebar di <?= count(demo_buildings()) ?> gedung</span>
      </div>
      <div class="stat-card">
        <span class="stat-icon green">●</span>
        <small>SEDANG HADIR</small>
        <strong><?= count(array_filter($lecturers, fn($l) => $l['attendance'] === 'Hadir')) ?></strong>
        <span class="stat-note">Status tersinkron dengan portal dosen</span>
      </div>
      <div class="stat-card">
        <span class="stat-icon amber">◌</span>
        <small>SEDANG SIBUK</small>
        <strong><?= count(array_filter($lecturers, fn($l) => $l['busy'] === 'Sibuk')) ?></strong>
        <span class="stat-note">Lokasi meja tetap dapat dilihat</span>
      </div>
    </div>

    <div class="dashboard-grid">
      <div class="panel panel-map">
        <div class="panel-head">
          <div>
            <p class="eyebrow">QUICK ACCESS · R-201</p>
            <h2>Denah Ruang Dosen Utama</h2>
          </div>
          <div style="display:flex;gap:12px">
            <a class="text-link" href="<?= e(url('/mahasiswa/3d.php?desk=C2')) ?>">3D →</a>
            <a class="text-link" href="<?= e(url('/mahasiswa/map.php?desk=C2')) ?>">Buka 2D →</a>
          </div>
        </div>
        <div class="dashboard-map">
          <div class="dash-path"></div>
          <?php foreach (range(1, 24) as $i):
            $code = chr(64 + (int)ceil($i / 4)) . (($i - 1) % 4 + 1);
          ?>
            <span class="dash-desk <?= $code === 'C2' ? 'selected' : '' ?>" style="--i:<?= $i ?>"><?= $code ?></span>
          <?php endforeach; ?>
          <span class="dash-entrance">PINTU MASUK</span>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">
          <div>
            <p class="eyebrow">RECENT SEARCHES</p>
            <h2>Aktivitas terakhir</h2>
          </div>
          <a class="text-link" href="<?= e(url('/mahasiswa/history.php')) ?>">Semua →</a>
        </div>
        <div class="activity">
          <?php if (!$history): ?>
            <p class="muted">Belum ada riwayat pencarian. Mulai cari dosen untuk mencatat riwayat Anda.</p>
          <?php else: ?>
            <?php foreach ($history as $idx => $h): ?>
              <div>
                <span class="activity-dot <?= $idx > 0 ? 'faded' : '' ?>"></span>
                <p>
                  <b>
                    <?php if (!empty($h['lecturer_id'])): ?>
                      <a href="<?= e(url('/mahasiswa/lecturer-detail.php?id=' . (int)$h['lecturer_id'])) ?>" style="color:inherit;text-decoration:none"><?= e($h['lecturer_name']) ?> (<?= e($h['desk']) ?>)</a>
                    <?php else: ?>
                      <?= e($h['action']) ?>
                    <?php endif; ?>
                  </b>
                  <small><?= e($h['action']) ?> · <?= e($h['timestamp']) ?></small>
                </p>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
