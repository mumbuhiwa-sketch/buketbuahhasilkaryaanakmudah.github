<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$q = trim($_GET['q'] ?? '');
$field = trim($_GET['field'] ?? '');
$building = trim($_GET['building'] ?? '');
$floor = trim($_GET['floor'] ?? '');
$attendance = trim($_GET['attendance'] ?? '');
$busy = trim($_GET['busy'] ?? '');

$all = demo_lecturers();
$buildings = demo_buildings();
$lecturers = array_values(array_filter($all, function (array $l) use ($q, $field, $building, $floor, $attendance, $busy): bool {
    if ($q !== '') {
        $matchQ = stripos($l['name'], $q) !== false
            || stripos($l['code'], $q) !== false
            || stripos($l['field'], $q) !== false
            || stripos($l['room_number'], $q) !== false
            || stripos($l['desk'], $q) !== false;
        if (!$matchQ) return false;
    }
    if ($field !== '' && $l['field'] !== $field) return false;
    if ($building !== '' && $l['building'] !== $building) return false;
    if ($floor !== '' && (string)$l['floor'] !== (string)$floor) return false;
    if ($attendance !== '' && $l['attendance'] !== $attendance) return false;
    if ($busy !== '' && $l['busy'] !== $busy) return false;
    return true;
}));

if ($q !== '' && isset($_GET['q'])) {
    record_search_history($_SESSION['user']['email'], $lecturers[0] ?? null, $q, "Pencarian kata kunci '{$q}'");
}

$fields = array_values(array_unique(array_column($all, 'field')));
sort($fields);

$pageTitle = 'Cari dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LECTURER DIRECTORY</p>
        <h1>Cari dosen</h1>
        <p class="muted">Cari berdasarkan nama, kode dosen, bidang, ruangan, atau nomor meja.</p>
      </div>
      <?php if ($q || $field || $building || $floor || $attendance || $busy): ?>
        <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/search.php')) ?>">Reset filter</a>
      <?php endif; ?>
    </div>

    <form class="search-toolbar search-toolbar-extended" method="get">
      <div class="search-input">
        <span>⌕</span>
        <input name="q" value="<?= e($q) ?>" placeholder="Nama, kode, ruang, atau meja...">
      </div>
      <select name="field">
        <option value="">Semua bidang</option>
        <?php foreach ($fields as $f): ?>
          <option value="<?= e($f) ?>" <?= $field === $f ? 'selected' : '' ?>><?= e($f) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="building">
        <option value="">Semua gedung</option>
        <?php foreach ($buildings as $b): ?>
          <option value="<?= e($b['code']) ?>" <?= $building === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="floor">
        <option value="">Semua lantai</option>
        <?php foreach ([1, 2, 3] as $n): ?>
          <option value="<?= $n ?>" <?= (string)$floor === (string)$n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
        <?php endforeach; ?>
      </select>
      <select name="attendance">
        <option value="">Semua kehadiran</option>
        <?php foreach (['Hadir', 'Tidak hadir', 'Tidak diketahui'] as $v): ?>
          <option value="<?= e($v) ?>" <?= $attendance === $v ? 'selected' : '' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="busy">
        <option value="">Semua kesibukan</option>
        <option value="Tersedia" <?= $busy === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
        <option value="Sibuk" <?= $busy === 'Sibuk' ? 'selected' : '' ?>>Sibuk</option>
      </select>
      <button class="btn btn-primary" type="submit">Terapkan</button>
    </form>

    <div class="results-meta">
      <span><?= count($lecturers) ?> dosen ditemukan</span>
      <span class="legend"><i class="status-dot hadir"></i> Hadir <i class="status-dot absent"></i> Tidak hadir</span>
    </div>

    <div class="lecturer-grid">
      <?php foreach ($lecturers as $l): ?>
        <article class="lecturer-card">
          <div class="avatar"><?= e(strtoupper(substr($l['name'], 0, 1))) ?></div>
          <div class="lecturer-main">
            <div class="lecturer-top">
              <div>
                <h3><?= e($l['name']) ?></h3>
                <span><?= e($l['code']) ?> · <?= e($l['field']) ?></span>
              </div>
              <span class="status-badge <?= e(status_badge_class($l['attendance'])) ?>"><i></i><?= e($l['attendance']) ?></span>
            </div>
            <div class="lecturer-location">
              <b><?= e($l['building_name']) ?></b> · Lantai <?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?> · Meja <b><?= e($l['desk']) ?></b>
            </div>
            <div class="lecturer-meta">
              <span>◉ <?= e($l['busy']) ?></span>
              <span>Update <?= e($l['updated']) ?></span>
            </div>
            <div class="card-actions">
              <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/lecturer-detail.php?id=' . (int)$l['id'])) ?>">Profil</a>
              <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/map.php?room=' . urlencode($l['room_number']) . '&desk=' . urlencode($l['desk']))) ?>">Denah 2D</a>
              <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($l['room_number']) . '&desk=' . urlencode($l['desk']))) ?>">3D</a>
              <a class="btn btn-primary btn-sm" href="<?= e(url('/mahasiswa/campus-map.php?lecturer=' . (int)$l['id'])) ?>">Navigasi →</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (!$lecturers): ?>
      <div class="panel empty-state">
        <h2>Dosen tidak ditemukan</h2>
        <p class="muted">Ubah kata kunci atau hapus sebagian filter pencarian.</p>
        <a class="btn btn-primary" href="<?= e(url('/mahasiswa/search.php')) ?>">Tampilkan semua dosen</a>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
