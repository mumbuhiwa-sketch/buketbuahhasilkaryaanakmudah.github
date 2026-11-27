<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$id = (int)($_GET['id'] ?? 1);
$l = lecturer_by_id($id);
if ($l) {
    record_search_history($_SESSION['user']['email'], $l, $l['name'], 'Melihat detail lokasi dosen');
}

$pageTitle = $l ? $l['name'] : 'Dosen tidak ditemukan';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <a href="<?= e(url('/mahasiswa/search.php')) ?>" class="back-link">← Kembali ke daftar dosen</a>

    <?php if (!$l): ?>
      <div class="panel empty-state">
        <h2>Data dosen tidak ditemukan</h2>
        <p class="muted">ID dosen yang diminta tidak tersedia dalam sistem.</p>
        <a class="btn btn-primary" href="<?= e(url('/mahasiswa/search.php')) ?>">Kembali ke pencarian</a>
      </div>
    <?php else: ?>
      <div class="detail-card">
        <div class="detail-avatar avatar"><?= e(strtoupper(substr($l['name'], 0, 1))) ?></div>
        <div class="detail-info">
          <p class="eyebrow">LECTURER PROFILE · <?= e($l['code']) ?></p>
          <h1><?= e($l['name']) ?></h1>
          <p class="muted"><?= e($l['field']) ?> · <?= e($l['email']) ?></p>
          <div class="detail-badges">
            <span class="status-badge <?= e(status_badge_class($l['attendance'])) ?>"><i></i><?= e($l['attendance']) ?></span>
            <span class="busy-badge">◉ <?= e($l['busy']) ?></span>
            <span class="busy-badge"><?= e($l['building_name']) ?> · Lantai <?= (int)$l['floor'] ?></span>
          </div>
        </div>
        <div class="detail-desk">
          <small>MEJA</small>
          <strong><?= e($l['desk']) ?></strong>
          <span><?= e($l['room']) ?></span>
        </div>
      </div>

      <div class="detail-columns">
        <div class="panel">
          <div class="panel-head">
            <div>
              <p class="eyebrow">TEACHING SCHEDULE</p>
              <h2>Jadwal mengajar</h2>
            </div>
          </div>
          <?php if (empty($l['schedule'])): ?>
            <p class="muted">Belum ada jadwal mengajar tercatat.</p>
          <?php else: ?>
            <?php foreach ($l['schedule'] as $s): ?>
              <div class="schedule-row">
                <b><?= e($s['day']) ?></b>
                <span><?= e($s['time']) ?></span>
                <strong><?= e($s['course']) ?></strong>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="panel detail-cta">
          <p class="eyebrow">READY TO GO?</p>
          <h2>Meja <?= e($l['desk']) ?> · <?= e($l['room_number']) ?></h2>
          <p>Pilih mode visualisasi atau mulai navigasi bertahap dari lokasi Anda menuju <?= e($l['building_name']) ?>, Lantai <?= (int)$l['floor'] ?>.</p>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:18px">
            <a class="btn btn-primary" href="<?= e(url('/mahasiswa/campus-map.php?lecturer=' . (int)$l['id'])) ?>">Mulai navigasi <span>↗</span></a>
            <a class="btn btn-light" href="<?= e(url('/mahasiswa/map.php?room=' . urlencode($l['room_number']) . '&desk=' . urlencode($l['desk']))) ?>">Denah 2D</a>
            <a class="btn btn-light" href="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($l['room_number']) . '&desk=' . urlencode($l['desk']))) ?>">Lihat 3D</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
