<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$allRooms = demo_rooms();
$allLecturers = demo_lecturers();

$requestedRoom = trim($_GET['room'] ?? '');
$requestedDesk = trim($_GET['desk'] ?? '');

if ($requestedRoom === '' && $requestedDesk !== '') {
    $found = lecturer_by_desk($requestedDesk);
    $requestedRoom = $found['room_number'] ?? 'R-201';
}
if ($requestedRoom === '') {
    $requestedRoom = 'R-201';
}

$room = room_by_number($requestedRoom) ?? room_by_number('R-201') ?? $allRooms[0];
$roomLecturers = array_values(array_filter($allLecturers, fn($l) => strcasecmp($l['room_number'], $room['number']) === 0));

$target = null;
if ($requestedDesk !== '') {
    $target = lecturer_by_desk($requestedDesk, $room['number']) ?? lecturer_by_desk($requestedDesk);
}
if (!$target && $roomLecturers) {
    $target = $roomLecturers[0];
}
if (!$target) {
    $target = lecturer_by_desk('C2') ?? $allLecturers[0];
}

$pageTitle = 'Denah 2D · ' . $room['number'];
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell map-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="map-heading">
      <div>
        <p class="eyebrow">INTERACTIVE FLOOR MAP · <?= e(strtoupper($room['building_name'])) ?> · LANTAI <?= (int)$room['floor'] ?></p>
        <h1>Denah 2D · <?= e($room['name']) ?> (<?= e($room['number']) ?>)</h1>
      </div>
      <div class="map-actions">
        <form method="get" style="display:flex;gap:6px;align-items:center">
          <select name="room" onchange="this.form.submit()" style="margin:0;width:auto;padding:9px 12px">
            <?php foreach ($allRooms as $r): ?>
              <option value="<?= e($r['number']) ?>" <?= $r['number'] === $room['number'] ? 'selected' : '' ?>><?= e($r['number']) ?> · <?= e($r['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <a class="btn btn-light" href="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($room['number']) . '&desk=' . urlencode($target['desk']))) ?>">Lihat 3D</a>
        <button class="btn btn-light" id="resetMap" type="button">Reset tampilan</button>
      </div>
    </div>

    <div class="map-layout">
      <div class="floor-panel">
        <div class="floor-toolbar">
          <span><i class="live-dot"></i> MAP READY · DRAG UNTUK GESER</span>
          <div>
            <button id="zoomOut" type="button" aria-label="Perkecil">−</button>
            <span id="zoomLevel">100%</span>
            <button id="zoomIn" type="button" aria-label="Perbesar">+</button>
          </div>
        </div>
        <div class="floor-viewport" id="floorViewport">
          <svg id="floorMap" viewBox="0 0 1000 620" role="img" aria-label="Denah ruangan interaktif">
            <defs>
              <pattern id="grid" width="28" height="28" patternUnits="userSpaceOnUse">
                <path d="M 28 0 L 0 0 0 28" fill="none" stroke="#e8edf3" stroke-width="1"/>
              </pattern>
              <filter id="glow">
                <feGaussianBlur stdDeviation="5" result="blur"/>
                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
              </filter>
            </defs>
            <rect width="1000" height="620" fill="#f7f9fc"/>
            <rect x="30" y="30" width="940" height="560" rx="8" fill="url(#grid)" stroke="#14213d" stroke-width="8"/>
            <g id="roomArchitecture"></g>
            <path id="routePath" d="" fill="none" stroke="#06b6d4" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="12 10" filter="url(#glow)"/>
            <g id="desks"></g>
            <g class="entrance">
              <path d="M460 590 L540 590 L540 570 L460 570Z" fill="#06b6d4"/>
              <text x="500" y="612" text-anchor="middle" class="svg-small">PINTU MASUK UTAMA</text>
            </g>
          </svg>
        </div>
        <div class="map-legend">
          <span><i class="legend-box target"></i> Tujuan terpilih</span>
          <span><i class="legend-box available"></i> Meja / area</span>
          <span><i class="legend-line"></i> Jalur lorong aman</span>
        </div>
      </div>

      <aside class="route-card">
        <p class="eyebrow">YOUR DESTINATION</p>
        <div class="destination">
          <span class="destination-desk" id="destDesk"><?= e($target['desk']) ?></span>
          <div>
            <h2 id="destName"><?= e($target['name']) ?></h2>
            <p id="destField"><?= e($target['field']) ?></p>
          </div>
        </div>
        <div class="route-status">
          <span id="destStatus"><i class="live-dot"></i> <?= e($target['attendance']) ?> · <?= e($target['busy']) ?></span>
          <b id="routeDistance">± 24 m</b>
        </div>
        <ol class="directions" id="directions">
          <li>Mulai dari pintu masuk utama <?= e($room['number']) ?></li>
          <li>Ikuti lorong aman menuju area tujuan</li>
          <li>Belok menuju meja <?= e($target['desk']) ?></li>
          <li>Lokasi dosen berhasil ditemukan</li>
        </ol>
        <div style="display:grid;gap:8px">
          <a id="detailLink" class="btn btn-primary btn-full" href="<?= e(url('/mahasiswa/lecturer-detail.php?id=' . (int)$target['id'])) ?>">Lihat detail dosen <span>↗</span></a>
          <a id="campusLink" class="btn btn-light btn-full" href="<?= e(url('/mahasiswa/campus-map.php?lecturer=' . (int)$target['id'])) ?>">Rute dari gedung lain</a>
        </div>
      </aside>
    </div>
  </section>
</main>
<script>
window.currentRoom = <?= json_encode($room) ?>;
window.roomLecturers = <?= json_encode($roomLecturers) ?>;
window.selectedDesk = <?= json_encode($target['desk']) ?>;
window.allLecturers = <?= json_encode($allLecturers) ?>;
</script>
<script src="<?= e(url('/assets/js/map.js')) ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
