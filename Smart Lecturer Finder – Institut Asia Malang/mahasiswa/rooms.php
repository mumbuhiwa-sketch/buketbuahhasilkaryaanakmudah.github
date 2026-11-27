<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$buildings = demo_buildings();
$allRooms = demo_rooms();
$building = trim($_GET['building'] ?? '');
$floor = trim($_GET['floor'] ?? '');

$rooms = array_values(array_filter($allRooms, function (array $r) use ($building, $floor): bool {
    if ($building !== '' && strcasecmp($r['building'], $building) !== 0) return false;
    if ($floor !== '' && (string)$r['floor'] !== (string)$floor) return false;
    return true;
}));

$pageTitle = 'Daftar ruangan';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="breadcrumb">
      <a href="<?= e(url('/mahasiswa/buildings.php')) ?>">Gedung</a> /
      <?php if ($building): ?>
        <a href="<?= e(url('/mahasiswa/floors.php?building=' . urlencode($building))) ?>">Lantai</a> /
      <?php endif; ?>
      <span>Daftar Ruangan</span>
    </div>

    <div class="page-heading">
      <div>
        <p class="eyebrow">ROOM DIRECTORY</p>
        <h1>Daftar ruangan</h1>
        <p class="muted"><?= count($rooms) ?> ruangan ditemukan dalam data simulasi.</p>
      </div>
      <form method="get" style="display:flex;gap:8px;flex-wrap:wrap">
        <select name="building" style="margin:0;width:auto">
          <option value="">Semua gedung</option>
          <?php foreach ($buildings as $b): ?>
            <option value="<?= e($b['code']) ?>" <?= $building === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="floor" style="margin:0;width:auto">
          <option value="">Semua lantai</option>
          <?php foreach ([1, 2, 3] as $n): ?>
            <option value="<?= $n ?>" <?= (string)$floor === (string)$n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary btn-sm" type="submit">Filter</button>
      </form>
    </div>

    <div class="panel table-wrap">
      <table>
        <thead>
          <tr><th>Nomor</th><th>Nama ruangan</th><th>Gedung</th><th>Lantai</th><th>Jenis</th><th>Kapasitas</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php if (!$rooms): ?>
            <tr><td colspan="7" class="muted">Tidak ada ruangan untuk filter gedung/lantai ini.</td></tr>
          <?php else: ?>
            <?php foreach ($rooms as $r): ?>
              <tr>
                <td><span class="desk-tag"><?= e($r['number']) ?></span></td>
                <td><b><?= e($r['name']) ?></b><small><?= e($r['description']) ?></small></td>
                <td><?= e($r['building_name']) ?></td>
                <td>Lantai <?= (int)$r['floor'] ?></td>
                <td><?= e($r['type']) ?></td>
                <td><?= (int)$r['capacity'] ?> kursi</td>
                <td>
                  <a class="text-link" href="<?= e(url('/mahasiswa/map.php?room=' . urlencode($r['number']))) ?>">2D</a> ·
                  <a class="text-link" href="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($r['number']))) ?>">3D →</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
