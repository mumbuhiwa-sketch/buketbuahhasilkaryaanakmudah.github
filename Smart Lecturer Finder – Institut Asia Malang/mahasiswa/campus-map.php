<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$lecturers = demo_lecturers();
$buildings = demo_buildings();

$target = null;
if (!empty($_GET['lecturer'])) {
    $target = lecturer_by_id((int)$_GET['lecturer']);
}
if (!$target && !empty($_GET['desk'])) {
    $target = lecturer_by_desk(trim($_GET['desk']));
}
if (!$target) {
    $target = lecturer_by_desk('B3') ?? $lecturers[0];
}

$myLoc = $_SESSION['my_location'] ?? ['building' => 'A', 'floor' => 1, 'area' => 'entrance', 'source' => 'simulation', 'label' => 'Pintu utama', 'updated' => 'Baru saja'];

$pageTitle = 'Peta kampus';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell campus-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading campus-heading">
      <div>
        <p class="eyebrow">SMART CAMPUS NAVIGATION · SIMULASI GRAF</p>
        <h1>Peta kampus</h1>
        <p class="muted">Navigasi antar gedung, perpindahan lantai, hingga menuju ruang dan meja dosen tujuan.</p>
      </div>
      <div class="simulation-badge"><i class="live-dot"></i> MODE SIMULASI</div>
    </div>

    <div class="campus-layout">
      <div class="campus-map-panel">
        <div class="campus-3d-preview">
          <div class="campus-3d-label">
            <span>ISOMETRIC CAMPUS MAP · 3D INTERAKTIF</span>
            <small>Drag untuk putar · scroll untuk zoom · rute otomatis mengikuti pilihan di kanan</small>
          </div>
          <div id="campus3dViewer" aria-label="Peta kampus 3D interaktif"></div>
        </div>

        <div class="floor-toolbar campus-toolbar">
          <span><i class="live-dot"></i> KLIK GEDUNG UNTUK UBAH LOKASI AWAL</span>
          <div>
            <button id="campusZoomOut" type="button">−</button>
            <span id="campusZoom">100%</span>
            <button id="campusZoomIn" type="button">+</button>
          </div>
        </div>

        <div class="campus-viewport" id="campusViewport">
          <svg id="campusMap" viewBox="0 0 1000 620" role="img" aria-label="Peta kampus simulasi">
            <defs>
              <pattern id="campusGrid" width="30" height="30" patternUnits="userSpaceOnUse">
                <path d="M30 0H0V30" fill="none" stroke="#dfe8ed" stroke-width="1"/>
              </pattern>
              <filter id="markerGlow">
                <feGaussianBlur stdDeviation="5" result="b"/>
                <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
              </filter>
            </defs>
            <rect width="1000" height="620" fill="#f7fafb"/>
            <rect x="0" y="0" width="1000" height="620" fill="url(#campusGrid)"/>
            <path d="M0 300 C190 250 300 370 500 300 S810 245 1000 330" fill="none" stroke="#d5e0e7" stroke-width="45"/>
            <path d="M0 300 C190 250 300 370 500 300 S810 245 1000 330" fill="none" stroke="#fff" stroke-width="31"/>
            <path d="M510 0 C480 130 570 210 500 300 S520 500 490 620" fill="none" stroke="#d5e0e7" stroke-width="34"/>
            <path d="M510 0 C480 130 570 210 500 300 S520 500 490 620" fill="none" stroke="#fff" stroke-width="22"/>
            <text x="80" y="274" class="road-label">JALAN KAMPUS UTAMA</text>
            <text x="540" y="160" class="road-label" transform="rotate(76 540 160)">JALUR PEJALAN KAKI</text>

            <g class="campus-building" data-building="A" transform="translate(95 80)">
              <rect width="205" height="130" rx="14"/>
              <rect x="18" y="40" width="35" height="72" rx="4"/>
              <rect x="62" y="40" width="35" height="72" rx="4"/>
              <rect x="106" y="40" width="35" height="72" rx="4"/>
              <rect x="150" y="40" width="35" height="72" rx="4"/>
              <text x="102" y="25" text-anchor="middle">GEDUNG A</text>
              <text x="102" y="105" text-anchor="middle" class="building-small">AKADEMIK</text>
            </g>

            <g class="campus-building" data-building="B" transform="translate(665 75)">
              <rect width="220" height="145" rx="14"/>
              <rect x="20" y="44" width="38" height="78" rx="4"/>
              <rect x="68" y="44" width="38" height="78" rx="4"/>
              <rect x="116" y="44" width="38" height="78" rx="4"/>
              <rect x="164" y="44" width="38" height="78" rx="4"/>
              <text x="110" y="25" text-anchor="middle">GEDUNG B</text>
              <text x="110" y="108" text-anchor="middle" class="building-small">RUANG DOSEN</text>
            </g>

            <g class="campus-building" data-building="C" transform="translate(95 420)">
              <rect width="205" height="120" rx="14"/>
              <rect x="20" y="40" width="45" height="58" rx="4"/>
              <rect x="80" y="40" width="45" height="58" rx="4"/>
              <rect x="140" y="40" width="45" height="58" rx="4"/>
              <text x="102" y="25" text-anchor="middle">GEDUNG C</text>
              <text x="102" y="82" text-anchor="middle" class="building-small">LABORATORIUM</text>
            </g>

            <g class="campus-building" data-building="LAB" transform="translate(398 430)">
              <rect width="204" height="110" rx="14"/>
              <rect x="20" y="38" width="46" height="52" rx="4"/>
              <rect x="79" y="38" width="46" height="52" rx="4"/>
              <rect x="138" y="38" width="46" height="52" rx="4"/>
              <text x="102" y="24" text-anchor="middle">GEDUNG LAB</text>
              <text x="102" y="78" text-anchor="middle" class="building-small">RISET &amp; AI</text>
            </g>

            <g class="campus-building" data-building="D" transform="translate(665 420)">
              <rect width="220" height="120" rx="14"/>
              <rect x="22" y="40" width="50" height="58" rx="4"/>
              <rect x="85" y="40" width="50" height="58" rx="4"/>
              <rect x="148" y="40" width="50" height="58" rx="4"/>
              <text x="110" y="25" text-anchor="middle">GEDUNG D</text>
              <text x="110" y="82" text-anchor="middle" class="building-small">ADMINISTRASI</text>
            </g>

            <g id="campusRoute"><path id="campusRoutePath" d=""/></g>
            <g id="campusMarkers">
              <g id="currentMarker" class="map-marker current" transform="translate(197 145)">
                <circle r="11"/>
                <circle r="25" class="accuracy"/>
                <text y="43">LOKASI SAYA</text>
              </g>
              <g id="targetMarker" class="map-marker target" transform="translate(775 145)">
                <path d="M0-20C-13-20-21-10-21 1c0 14 21 34 21 34S21 15 21 1C21-10 13-20 0-20Z"/>
                <circle r="6"/>
                <text y="55" id="targetMarkerText">TUJUAN</text>
              </g>
            </g>
          </svg>
        </div>

        <div class="campus-map-legend">
          <span><i class="marker-swatch blue"></i> Lokasi saya</span>
          <span><i class="marker-swatch cyan"></i> Tujuan</span>
          <span><i class="route-swatch"></i> Rute graf simulasi</span>
          <span><i class="building-swatch"></i> Gedung (klik untuk pilih asal)</span>
        </div>
      </div>

      <aside class="campus-control">
        <div class="location-card">
          <div class="location-card-head">
            <span class="eyebrow">LOKASI SAYA</span>
            <span class="location-status"><i class="live-dot"></i> <?= e(strtoupper($myLoc['source'])) ?></span>
          </div>
          <h2 id="currentPlace">Gedung <?= e($myLoc['building']) ?></h2>
          <p id="currentDetail">Lantai <?= (int)$myLoc['floor'] ?> · <?= e($myLoc['label'] ?? 'Pintu utama') ?></p>
          <div class="coordinate-row">
            <span id="locationAccuracy">Akurasi simulasi ± 8 m</span>
            <span id="lastUpdated"><?= e($myLoc['updated'] ?? 'Baru saja') ?></span>
          </div>
        </div>

        <div class="panel route-planner">
          <p class="eyebrow">PLAN YOUR ROUTE</p>
          <h2>Ke mana kamu pergi?</h2>
          <label>Lokasi saya
            <select id="startBuilding">
              <?php foreach ($buildings as $b): ?>
                <option value="<?= e($b['code']) ?>" <?= $myLoc['building'] === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <div class="two-fields">
            <label>Lantai
              <select id="startFloor">
                <?php foreach ([1, 2, 3] as $n): ?>
                  <option value="<?= $n ?>" <?= (int)$myLoc['floor'] === $n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Area
              <select id="startArea">
                <option value="entrance" <?= $myLoc['area'] === 'entrance' ? 'selected' : '' ?>>Pintu utama</option>
                <option value="stair" <?= $myLoc['area'] === 'stair' ? 'selected' : '' ?>>Dekat tangga</option>
                <option value="corridor" <?= $myLoc['area'] === 'corridor' ? 'selected' : '' ?>>Lorong utama</option>
              </select>
            </label>
          </div>
          <label>Tujuan dosen
            <select id="lecturerTarget">
              <?php foreach ($lecturers as $l): ?>
                <option value="<?= (int)$l['id'] ?>" <?= (int)$l['id'] === (int)$target['id'] ? 'selected' : '' ?>>
                  <?= e($l['name']) ?> · <?= e($l['building_name']) ?> Lt.<?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?> (<?= e($l['desk']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="btn btn-primary btn-full" id="applyRoute" type="button">Hitung rute terbaik <span>↗</span></button>
          <button class="btn btn-light btn-full" id="useRealLocation" type="button" style="margin-top:8px">Deteksi GPS perangkat</button>
          <p class="microcopy" id="locationMessage">Lokasi awal disinkronkan dari menu Lokasi Saya. Ubah titik awal kapan saja untuk rerouting otomatis.</p>
        </div>

        <div class="route-summary">
          <div><small>JARAK RUTE</small><strong id="distance">± 84 m</strong></div>
          <div><small>ESTIMASI WAKTU</small><strong id="duration">± 2 menit</strong></div>
        </div>
      </aside>
    </div>

    <div class="navigation-drawer">
      <div class="nav-drawer-main">
        <div class="next-step">
          <span class="step-icon">↗</span>
          <div>
            <small id="navStateLabel">NEXT STEP</small>
            <strong id="nextStep">Tekan “Mulai navigasi” untuk memulai panduan langkah</strong>
          </div>
        </div>
        <div class="nav-actions">
          <button class="btn btn-primary" id="startNavigation" type="button">Mulai navigasi</button>
          <button class="btn btn-light" id="nextNavStep" type="button" disabled>Langkah berikut →</button>
          <button class="btn btn-light" id="endNavigation" type="button" disabled>Akhiri</button>
          <a class="btn btn-light" id="roomMapLink" href="<?= e(url('/mahasiswa/map.php?room=' . urlencode($target['room_number']) . '&desk=' . urlencode($target['desk']))) ?>">Denah 2D</a>
          <a class="btn btn-light" id="room3dLink" href="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($target['room_number']) . '&desk=' . urlencode($target['desk']))) ?>">Lihat 3D</a>
        </div>
      </div>
      <ol class="step-list" id="stepList"></ol>
    </div>
  </section>
</main>
<script>
window.campusLecturers = <?= json_encode($lecturers) ?>;
window.campusBuildings = <?= json_encode($buildings) ?>;
window.initialLecturerId = <?= (int)$target['id'] ?>;
</script>
<script src="https://unpkg.com/three@0.149.0/build/three.min.js"></script>
<script src="<?= e(url('/assets/js/campus-3d.js')) ?>"></script>
<script src="<?= e(url('/assets/js/campus-map.js')) ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
