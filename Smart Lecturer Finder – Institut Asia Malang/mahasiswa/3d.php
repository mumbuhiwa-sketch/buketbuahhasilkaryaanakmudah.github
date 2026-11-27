<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$allRooms = demo_rooms();
$allBuildings = demo_buildings();
$allLecturers = demo_lecturers();

$requestedBuilding = trim($_GET['building'] ?? '');
$requestedRoom = trim($_GET['room'] ?? '');
$requestedDesk = trim($_GET['desk'] ?? '');
$mode = ($requestedBuilding !== '' && $requestedRoom === '' && $requestedDesk === '') ? 'building' : 'room';

if ($requestedRoom === '' && $requestedDesk !== '') {
    $found = lecturer_by_desk($requestedDesk);
    $requestedRoom = $found['room_number'] ?? 'R-201';
}
if ($requestedRoom === '') {
    if ($requestedBuilding !== '') {
        $matchRoom = array_values(array_filter($allRooms, fn($r) => strcasecmp($r['building'], $requestedBuilding) === 0));
        $requestedRoom = $matchRoom[0]['number'] ?? 'R-201';
    } else {
        $requestedRoom = 'R-201';
    }
}

$room = room_by_number($requestedRoom) ?? room_by_number('R-201') ?? $allRooms[0];
$building = building_by_code($requestedBuilding !== '' ? $requestedBuilding : $room['building']) ?? $allBuildings[1];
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

$pageTitle = 'Denah 3D · ' . ($mode === 'building' ? $building['name'] : $room['number']);
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">3D CAMPUS MODEL · SIMULASI INTERAKTIF</p>
        <h1>Denah 3D · <?= e($mode === 'building' ? $building['name'] : $room['name'] . ' (' . $room['number'] . ')') ?></h1>
        <p class="muted">Putar (drag kiri), geser kamera (drag kanan / Shift+drag), zoom (scroll), dan klik meja 3D untuk memilih tujuan.</p>
      </div>
      <div class="simulation-badge"><i class="live-dot"></i> MODEL SIMULASI</div>
    </div>

    <div class="viewer-layout">
      <div class="panel viewer-panel">
        <div class="viewer-toolbar">
          <span id="modeLabel"><?= e(strtoupper($building['name'])) ?> · LANTAI <?= (int)$room['floor'] ?> · <?= e($room['number']) ?></span>
          <div>
            <button class="btn btn-light btn-sm" id="toggleMode" type="button"><?= $mode === 'building' ? 'Masuk Interior' : 'Lihat Gedung 3D' ?></button>
            <button class="btn btn-light btn-sm" id="toggleRoof" type="button">Atap</button>
            <button class="btn btn-light btn-sm" id="topView" type="button">Atas</button>
            <button class="btn btn-light btn-sm" id="isoView" type="button">Isometrik</button>
            <button class="btn btn-light btn-sm" id="resetView" type="button">Reset</button>
          </div>
        </div>
        <div id="threeViewer" aria-label="Model 3D interaktif"></div>
        <div class="viewer-caption">
          <span><i class="legend-box target"></i> Meja tujuan aktif</span>
          <span><i class="legend-line"></i> Jalur menuju meja</span>
          <span>Klik meja pada model 3D untuk memilih dosen</span>
        </div>
      </div>

      <aside class="panel viewer-info">
        <p class="eyebrow">TUJUAN TERPILIH</p>
        <div class="destination">
          <span class="destination-desk" id="infoDesk"><?= e($target['desk']) ?></span>
          <div>
            <h2 id="infoName"><?= e($target['name']) ?></h2>
            <p id="infoMeta"><?= e($target['room_number']) ?> · <?= e($target['building_name']) ?> · Lantai <?= (int)$target['floor'] ?></p>
          </div>
        </div>

        <div class="model-facts">
          <span><b><?= e($room['number']) ?></b> ruang</span>
          <span><b><?= (int)$building['floors'] ?></b> lantai</span>
          <span><b><?= $room['number'] === 'R-201' ? 24 : max(1, count($roomLecturers)) ?></b> meja</span>
        </div>

        <label style="display:block;margin-bottom:14px">Ganti ruangan
          <select id="roomSwitcher" onchange="location.href=this.value">
            <?php foreach ($allRooms as $r): ?>
              <option value="<?= e(url('/mahasiswa/3d.php?room=' . urlencode($r['number']))) ?>" <?= $r['number'] === $room['number'] ? 'selected' : '' ?>>
                <?= e($r['number']) ?> · <?= e($r['name']) ?> (<?= e($r['building']) ?> Lt.<?= (int)$r['floor'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <div style="display:grid;gap:8px">
          <a id="infoDetailLink" class="btn btn-light btn-full" href="<?= e(url('/mahasiswa/lecturer-detail.php?id=' . (int)$target['id'])) ?>">Lihat profil dosen</a>
          <a id="info2dLink" class="btn btn-light btn-full" href="<?= e(url('/mahasiswa/map.php?room=' . urlencode($room['number']) . '&desk=' . urlencode($target['desk']))) ?>">Buka Denah 2D</a>
          <a id="infoNavLink" class="btn btn-primary btn-full" href="<?= e(url('/mahasiswa/campus-map.php?lecturer=' . (int)$target['id'])) ?>">Lanjutkan navigasi →</a>
        </div>
      </aside>
    </div>
  </section>
</main>
<script src="https://unpkg.com/three@0.149.0/build/three.min.js"></script>
<script>
(function () {
  const base = window.APP_BASE || '';
  const mount = document.getElementById('threeViewer');
  if (!mount) return;
  if (!window.THREE) {
    mount.innerHTML = '<div style="padding:48px;text-align:center;color:#64748b"><h3>Model 3D tidak dapat dimuat</h3><p>Browser memerlukan akses internet ke CDN Three.js. Anda tetap dapat menggunakan <a href="' + base + '/mahasiswa/map.php">Denah 2D</a>.</p></div>';
    return;
  }

  const roomData = <?= json_encode($room) ?>;
  const buildingData = <?= json_encode($building) ?>;
  const roomLecturers = <?= json_encode($roomLecturers) ?>;
  const allLecturers = <?= json_encode($allLecturers) ?>;
  let currentMode = <?= json_encode($mode) ?>;
  let activeDesk = <?= json_encode($target['desk']) ?>;
  let showRoof = true;

  const scene = new THREE.Scene();
  scene.background = new THREE.Color(0xdfeaf2);
  const camera = new THREE.PerspectiveCamera(38, mount.clientWidth / Math.max(420, mount.clientHeight), 0.1, 1000);
  const renderer = new THREE.WebGLRenderer({ antialias: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.setSize(mount.clientWidth, Math.max(420, mount.clientHeight));
  mount.appendChild(renderer.domElement);

  scene.add(new THREE.HemisphereLight(0xffffff, 0x65758a, 2.2));
  const sun = new THREE.DirectionalLight(0xffffff, 2.2);
  sun.position.set(-10, 22, 12);
  scene.add(sun);

  const root = new THREE.Group();
  const roofGroup = new THREE.Group();
  scene.add(root);
  scene.add(roofGroup);

  let clickableDesks = [];
  let pathLine = null;
  let beacon = null;
  let deskCoords = [];

  const mat = c => new THREE.MeshStandardMaterial({ color: c, roughness: 0.78 });
  const box = (x, y, z, w, h, d, c, group = root) => {
    const o = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat(c));
    o.position.set(x, y, z);
    group.add(o);
    return o;
  };

  function makeLabelSprite(text, bg = '#14213d', fg = '#ffffff') {
    const canvas = document.createElement('canvas');
    canvas.width = 160;
    canvas.height = 64;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = bg;
    ctx.beginPath();
    ctx.roundRect(4, 4, 152, 56, 12);
    ctx.fill();
    ctx.fillStyle = fg;
    ctx.font = 'bold 28px monospace';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(text, 80, 34);
    const tex = new THREE.CanvasTexture(canvas);
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, transparent: true }));
    sp.scale.set(1.2, 0.48, 1);
    return sp;
  }

  function clearGroup(g) {
    while (g.children.length) {
      const ch = g.children.pop();
      if (ch.geometry) ch.geometry.dispose();
    }
  }

  function updateRouteAndInfo(code) {
    activeDesk = code;
    const l = roomLecturers.find(x => x.desk === code) || allLecturers.find(x => x.desk === code && x.room_number === roomData.number);
    if (l) {
      document.getElementById('infoDesk').textContent = l.desk;
      document.getElementById('infoName').textContent = l.name;
      document.getElementById('infoMeta').textContent = `${l.room_number} · ${l.building_name} · Lantai ${l.floor}`;
      document.getElementById('infoDetailLink').href = `${base}/mahasiswa/lecturer-detail.php?id=${l.id}`;
      document.getElementById('info2dLink').href = `${base}/mahasiswa/map.php?room=${encodeURIComponent(l.room_number)}&desk=${encodeURIComponent(l.desk)}`;
      document.getElementById('infoNavLink').href = `${base}/mahasiswa/campus-map.php?lecturer=${l.id}`;
    }

    clickableDesks.forEach(mesh => {
      const isT = mesh.userData.deskCode === code;
      mesh.material.color.setHex(isT ? 0x06b6d4 : 0xc99b6b);
    });

    const targetPos = deskCoords.find(d => d.code === code) || deskCoords[0];
    if (targetPos && beacon) {
      beacon.position.set(targetPos.x, 1.65, targetPos.z);
    }
    if (targetPos) {
      if (pathLine) {
        root.remove(pathLine);
        pathLine.geometry.dispose();
      }
      const start = new THREE.Vector3(0, 0.32, 6.2);
      const aisleZ = targetPos.z < 0 ? 0.5 : 3.6;
      const pts = [
        start,
        new THREE.Vector3(0, 0.32, aisleZ),
        new THREE.Vector3(targetPos.x, 0.32, aisleZ),
        new THREE.Vector3(targetPos.x, 0.32, targetPos.z),
      ];
      pathLine = new THREE.Line(
        new THREE.BufferGeometry().setFromPoints(pts),
        new THREE.LineDashedMaterial({ color: 0x06b6d4, dashSize: 0.35, gapSize: 0.18 })
      );
      pathLine.computeLineDistances();
      root.add(pathLine);
    }
  }

  function buildRoomScene() {
    clearGroup(root);
    clearGroup(roofGroup);
    clickableDesks = [];
    deskCoords = [];
    pathLine = null;

    document.getElementById('modeLabel').textContent = `${buildingData.name.toUpperCase()} · LANTAI ${roomData.floor} · ${roomData.number}`;
    document.getElementById('toggleMode').textContent = 'Lihat Gedung 3D';

    // Lantai & ubin
    box(0, -0.18, 0, 20, 0.35, 14, 0xf5f7f9);
    for (let x = -9; x <= 9; x += 2) {
      for (let z = -6; z <= 6; z += 2) {
        box(x, 0.02, z, 1.94, 0.04, 1.94, 0xe9eef0);
      }
    }
    // Dinding belakang, kiri, kanan, dan dinding depan dengan bukaan pintu masuk
    box(0, 3.1, -6.8, 20, 6.2, 0.25, 0xc6d3dc);
    box(-9.8, 3.1, 0, 0.25, 6.2, 13.6, 0xc6d3dc);
    box(9.8, 3.1, 0, 0.25, 6.2, 13.6, 0xc6d3dc);
    box(-5.8, 1.8, 6.8, 8.2, 3.6, 0.22, 0xd4e0e8);
    box(5.8, 1.8, 6.8, 8.2, 3.6, 0.22, 0xd4e0e8);
    box(0, 3.2, 6.8, 3.6, 0.8, 0.24, 0x06b6d4);

    // Atap (di roofGroup agar bisa auto-hide saat tampilan atas)
    const ceiling = new THREE.Mesh(
      new THREE.BoxGeometry(20, 0.18, 14),
      new THREE.MeshStandardMaterial({ color: 0xd6e2e8, transparent: true, opacity: 0.45 })
    );
    ceiling.position.set(0, 6.2, 0);
    roofGroup.add(ceiling);

    // Jendela
    for (let x = -7; x <= 7; x += 3.5) {
      box(x, 2.3, -6.62, 2.7, 1.8, 0.08, 0xf3d7ae);
      box(x, 2.6, -6.55, 2.2, 0.15, 0.08, 0xffffff);
    }

    const roomTag = makeLabelSprite(roomData.number, '#2563eb');
    roomTag.position.set(0, 4.2, 6.6);
    root.add(roomTag);

    if (roomData.number === 'R-201') {
      const rows = ['A', 'B', 'C', 'D', 'E', 'F'];
      rows.forEach((r, ri) => {
        for (let col = 1; col <= 4; col++) {
          const code = r + col;
          const x = -6.3 + (col - 1) * 4.2;
          const z = -4.3 + ri * 1.7;
          const isT = code === activeDesk;
          const deskMesh = box(x, 0.62, z, 2.5, 0.28, 1.05, isT ? 0x06b6d4 : 0xc99b6b);
          deskMesh.userData.deskCode = code;
          clickableDesks.push(deskMesh);

          box(x, 0.55, z + 0.72, 0.65, 0.12, 0.65, 0x1b2b4a);
          box(x, 0.95, z + 1.05, 0.1, 0.8, 0.1, 0x1b2b4a);
          box(x, 0.78, z - 0.25, 0.65, 0.42, 0.08, 0x243b64);

          const sp = makeLabelSprite(code, isT ? '#06b6d4' : '#14213d');
          sp.position.set(x, 1.25, z);
          root.add(sp);
          deskCoords.push({ code, x, z });
        }
      });
    } else {
      const items = roomLecturers.length ? roomLecturers : [{ desk: 'M1' }, { desk: 'M2' }, { desk: 'M3' }, { desk: 'M4' }];
      items.forEach((it, idx) => {
        const x = (idx % 2 === 0 ? -3.5 : 3.5);
        const z = -3.2 + Math.floor(idx / 2) * 3.0;
        const code = it.desk || ('M' + (idx + 1));
        const deskMesh = box(x, 0.65, z, 3.2, 0.3, 1.3, code === activeDesk ? 0x06b6d4 : 0xc99b6b);
        deskMesh.userData.deskCode = code;
        clickableDesks.push(deskMesh);
        box(x, 0.55, z + 0.9, 0.7, 0.15, 0.7, 0x1b2b4a);
        const sp = makeLabelSprite(code, code === activeDesk ? '#06b6d4' : '#14213d');
        sp.position.set(x, 1.3, z);
        root.add(sp);
        deskCoords.push({ code, x, z });
      });
    }

    // Meja rapat & lemari
    box(0, 0.42, 2.4, 4.6, 0.16, 2.1, 0xc99b6b);
    box(-7, 0.9, 4.8, 1.2, 1.8, 0.8, 0x6ea878);
    box(7, 0.75, 4.8, 1.4, 1.5, 0.9, 0xdbc9a8);

    beacon = box(0, 1.65, 0, 0.22, 1.7, 0.22, 0x06b6d4);
    beacon.userData.pulse = true;
    updateRouteAndInfo(activeDesk);
  }

  function buildBuildingScene() {
    clearGroup(root);
    clearGroup(roofGroup);
    clickableDesks = [];
    deskCoords = [];
    pathLine = null;
    beacon = null;

    document.getElementById('modeLabel').textContent = `MODEL EKSTERIOR · ${buildingData.name.toUpperCase()} (${buildingData.floors} LANTAI)`;
    document.getElementById('toggleMode').textContent = 'Masuk Interior';

    const floors = parseInt(buildingData.floors || 2, 10);
    box(0, -0.25, 0, 22, 0.5, 16, 0xdce7ef);

    for (let f = 0; f < floors; f++) {
      const y = f * 3.2;
      // Pelat lantai
      box(0, y + 0.1, 0, 14, 0.2, 10, f + 1 === parseInt(roomData.floor, 10) ? 0xbae6fd : 0xf1f5f9);
      // Pilar sudut
      [[-6.8, -4.8], [6.8, -4.8], [-6.8, 4.8], [6.8, 4.8]].forEach(([px, pz]) => {
        box(px, y + 1.6, pz, 0.35, 3.0, 0.35, 0x14213d);
      });
      // Tangga & lift core
      box(-5.2, y + 1.4, -3.2, 2.2, 2.6, 2.2, 0x2563eb);
      const flLabel = makeLabelSprite('LT ' + (f + 1), f + 1 === parseInt(roomData.floor, 10) ? '#06b6d4' : '#14213d');
      flLabel.position.set(7.6, y + 1.5, 0);
      root.add(flLabel);
    }

    const roof = box(0, floors * 3.2 + 0.2, 0, 14.6, 0.3, 10.6, 0x14213d, roofGroup);
    roof.material.transparent = true;
    roof.material.opacity = 0.65;
    const bTag = makeLabelSprite(buildingData.name, '#2563eb');
    bTag.position.set(0, floors * 3.2 + 1.5, 0);
    bTag.scale.set(2.4, 0.8, 1);
    root.add(bTag);
  }

  const controls = {
    target: new THREE.Vector3(0, 0.5, 0),
    theta: 0.72,
    phi: 0.72,
    radius: 25,
    mode: null,
    x: 0,
    y: 0,
    render() {
      camera.position.set(
        this.target.x + this.radius * Math.sin(this.phi) * Math.sin(this.theta),
        this.target.y + this.radius * Math.cos(this.phi),
        this.target.z + this.radius * Math.sin(this.phi) * Math.cos(this.theta)
      );
      camera.lookAt(this.target);
      roofGroup.visible = showRoof && this.phi >= 0.45;
    },
  };

  const raycaster = new THREE.Raycaster();
  const pointer = new THREE.Vector2();
  let downPos = { x: 0, y: 0 };

  const orbit = renderer.domElement;
  orbit.addEventListener('contextmenu', e => e.preventDefault());
  orbit.addEventListener('pointerdown', e => {
    controls.mode = (e.button === 2 || e.shiftKey) ? 'pan' : 'orbit';
    controls.x = e.clientX;
    controls.y = e.clientY;
    downPos = { x: e.clientX, y: e.clientY };
    orbit.setPointerCapture(e.pointerId);
  });
  orbit.addEventListener('pointerup', e => {
    const moved = Math.hypot(e.clientX - downPos.x, e.clientY - downPos.y);
    controls.mode = null;
    if (moved < 5 && currentMode === 'room' && clickableDesks.length) {
      const rect = orbit.getBoundingClientRect();
      pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
      raycaster.setFromCamera(pointer, camera);
      const hits = raycaster.intersectObjects(clickableDesks);
      if (hits.length && hits[0].object.userData.deskCode) {
        updateRouteAndInfo(hits[0].object.userData.deskCode);
      }
    }
  });
  orbit.addEventListener('pointermove', e => {
    if (!controls.mode) return;
    const dx = e.clientX - controls.x;
    const dy = e.clientY - controls.y;
    if (controls.mode === 'orbit') {
      controls.theta -= dx * 0.01;
      controls.phi = Math.max(0.12, Math.min(1.45, controls.phi + dy * 0.01));
    } else {
      controls.target.x = Math.max(-10, Math.min(10, controls.target.x - dx * 0.025));
      controls.target.z = Math.max(-8, Math.min(8, controls.target.z - dy * 0.025));
    }
    controls.x = e.clientX;
    controls.y = e.clientY;
    controls.render();
  });
  orbit.addEventListener('wheel', e => {
    e.preventDefault();
    controls.radius = Math.max(10, Math.min(40, controls.radius + e.deltaY * 0.025));
    controls.render();
  }, { passive: false });

  if (currentMode === 'building') {
    buildBuildingScene();
  } else {
    buildRoomScene();
  }
  controls.render();

  function tick(t) {
    requestAnimationFrame(tick);
    if (beacon) {
      beacon.position.y = 1.65 + Math.sin(t * 0.004) * 0.18;
    }
    renderer.render(scene, camera);
  }
  tick(0);

  function resize() {
    camera.aspect = mount.clientWidth / Math.max(420, mount.clientHeight);
    camera.updateProjectionMatrix();
    renderer.setSize(mount.clientWidth, Math.max(420, mount.clientHeight));
  }
  addEventListener('resize', resize);

  document.getElementById('toggleMode').onclick = () => {
    currentMode = currentMode === 'room' ? 'building' : 'room';
    controls.target.set(0, 0.5, 0);
    if (currentMode === 'building') buildBuildingScene();
    else buildRoomScene();
    controls.render();
  };
  document.getElementById('toggleRoof').onclick = () => {
    showRoof = !showRoof;
    controls.render();
  };
  document.getElementById('topView').onclick = () => {
    controls.theta = 0;
    controls.phi = 0.14;
    controls.radius = 24;
    controls.render();
  };
  document.getElementById('isoView').onclick = () => {
    controls.theta = 0.72;
    controls.phi = 0.72;
    controls.radius = 25;
    controls.render();
  };
  document.getElementById('resetView').onclick = () => {
    controls.target.set(0, 0.5, 0);
    controls.theta = 0.72;
    controls.phi = 0.72;
    controls.radius = 25;
    showRoof = true;
    controls.render();
  };
})();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
