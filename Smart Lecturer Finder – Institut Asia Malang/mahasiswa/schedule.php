<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$day = trim($_GET['day'] ?? '');
$q = trim($_GET['q'] ?? '');
$lecturers = demo_lecturers();

$rows = [];
foreach ($lecturers as $l) {
    foreach ($l['schedule'] as $s) {
        if ($day !== '' && strcasecmp($s['day'], $day) !== 0) continue;
        if ($q !== '' && stripos($l['name'], $q) === false && stripos($s['course'], $q) === false) continue;
        $rows[] = ['lecturer' => $l, 'schedule' => $s];
    }
}

$pageTitle = 'Jadwal dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LECTURER SCHEDULES</p>
        <h1>Jadwal dosen</h1>
        <p class="muted">Jadwal mengajar dosen untuk memperkirakan waktu konsultasi terbaik.</p>
      </div>
      <form method="get" style="display:flex;gap:8px;flex-wrap:wrap">
        <input name="q" value="<?= e($q) ?>" placeholder="Cari dosen / matkul..." style="margin:0;width:190px">
        <select name="day" style="margin:0;width:auto">
          <option value="">Semua hari</option>
          <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $d): ?>
            <option value="<?= $d ?>" <?= $day === $d ? 'selected' : '' ?>><?= $d ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary btn-sm" type="submit">Filter</button>
      </form>
    </div>

    <div class="panel table-wrap">
      <table>
        <thead>
          <tr><th>Dosen</th><th>Hari</th><th>Waktu</th><th>Mata kuliah</th><th>Lokasi</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="muted">Tidak ada jadwal yang cocok dengan filter.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $row):
              $l = $row['lecturer'];
              $s = $row['schedule'];
            ?>
              <tr>
                <td>
                  <b><a href="<?= e(url('/mahasiswa/lecturer-detail.php?id=' . (int)$l['id'])) ?>" style="color:inherit;text-decoration:none"><?= e($l['name']) ?></a></b>
                  <small><?= e($l['code']) ?></small>
                </td>
                <td><?= e($s['day']) ?></td>
                <td><?= e($s['time']) ?></td>
                <td><?= e($s['course']) ?></td>
                <td><span class="desk-tag"><?= e($l['room_number']) ?> · <?= e($l['desk']) ?></span></td>
                <td><span class="status-badge <?= e(status_badge_class($l['attendance'])) ?>"><i></i><?= e($l['busy']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
