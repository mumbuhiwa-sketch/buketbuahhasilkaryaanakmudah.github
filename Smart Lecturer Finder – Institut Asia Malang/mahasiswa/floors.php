<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$buildings = demo_buildings();
$buildingCode = $_GET['building'] ?? 'B';
$b = building_by_code($buildingCode) ?? $buildings[0];
$floors = demo_floors($b['code']);
$rooms = demo_rooms();

$pageTitle = 'Daftar lantai';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="breadcrumb">
      <a href="<?= e(url('/mahasiswa/buildings.php')) ?>">Daftar Gedung</a> / <span><?= e($b['name']) ?></span>
    </div>
    <div class="page-heading">
      <div>
        <p class="eyebrow">FLOOR DIRECTORY · <?= e($b['name']) ?></p>
        <h1>Pilih lantai</h1>
        <p class="muted">Pilih lantai untuk melihat daftar ruangan, tangga, lift, dan denah simulasi.</p>
      </div>
      <form method="get" style="display:flex;gap:8px;align-items:center">
        <select name="building" onchange="this.form.submit()" style="margin:0;width:auto">
          <?php foreach ($buildings as $opt): ?>
            <option value="<?= e($opt['code']) ?>" <?= $opt['code'] === $b['code'] ? 'selected' : '' ?>><?= e($opt['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <div class="floor-list">
      <?php foreach ($floors as $f):
        $fNum = (int)$f['floor_number'];
        $cnt = count(array_filter($rooms, fn($r) => $r['building'] === $b['code'] && (int)$r['floor'] === $fNum));
      ?>
        <a class="panel floor-item" href="<?= e(url('/mahasiswa/rooms.php?building=' . urlencode($b['code']) . '&floor=' . $fNum)) ?>">
          <span class="floor-number">0<?= $fNum ?></span>
          <div>
            <h2><?= e($f['name']) ?> · <?= $cnt ?> ruang</h2>
            <p><?= e($f['facilities']) ?></p>
          </div>
          <span>→</span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
