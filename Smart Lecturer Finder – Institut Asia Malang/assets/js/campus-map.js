(function () {
  const base = window.APP_BASE || '';
  const lecturers = window.campusLecturers || [];
  const campusMap = document.getElementById('campusMap');
  const currentMarker = document.getElementById('currentMarker');
  const targetMarker = document.getElementById('targetMarker');
  const targetMarkerText = document.getElementById('targetMarkerText');
  const routePath = document.getElementById('campusRoutePath');
  const startBuilding = document.getElementById('startBuilding');
  const startFloor = document.getElementById('startFloor');
  const startArea = document.getElementById('startArea');
  const targetSelect = document.getElementById('lecturerTarget');
  if (!campusMap || !startBuilding || !targetSelect) return;

  // Graf node & edge jalan kampus (SVG koordinat + jarak meter simulasi)
  const nodes = {
    A: { x: 197, y: 145, label: 'Gedung A' },
    B: { x: 775, y: 147, label: 'Gedung B' },
    C: { x: 197, y: 480, label: 'Gedung C' },
    D: { x: 775, y: 480, label: 'Gedung D' },
    LAB: { x: 500, y: 485, label: 'Gedung Laboratorium' },
    J_NW: { x: 197, y: 300, label: 'Simpang Barat Jalan Kampus' },
    J_MID: { x: 500, y: 300, label: 'Bundaran Tengah Kampus' },
    J_NE: { x: 775, y: 300, label: 'Simpang Timur Jalan Kampus' },
    J_SOUTH: { x: 500, y: 410, label: 'Simpang Selatan Pejalan Kaki' },
  };

  const rawEdges = [
    ['A', 'J_NW', 24],
    ['C', 'J_NW', 28],
    ['B', 'J_NE', 24],
    ['D', 'J_NE', 28],
    ['J_NW', 'J_MID', 42],
    ['J_MID', 'J_NE', 42],
    ['J_MID', 'J_SOUTH', 22],
    ['LAB', 'J_SOUTH', 16],
    ['C', 'J_SOUTH', 44],
    ['D', 'J_SOUTH', 44],
  ];

  const graph = {};
  Object.keys(nodes).forEach(k => { graph[k] = []; });
  rawEdges.forEach(([u, v, w]) => {
    graph[u].push({ to: v, w });
    graph[v].push({ to: u, w });
  });

  function shortestPath(startId, endId) {
    if (startId === endId) return { path: [startId], dist: 0 };
    const dist = {}, prev = {}, visited = new Set();
    Object.keys(nodes).forEach(k => { dist[k] = Infinity; prev[k] = null; });
    dist[startId] = 0;

    while (true) {
      let u = null;
      for (const k of Object.keys(nodes)) {
        if (!visited.has(k) && (u === null || dist[k] < dist[u])) u = k;
      }
      if (u === null || dist[u] === Infinity || u === endId) break;
      visited.add(u);
      for (const edge of graph[u]) {
        const alt = dist[u] + edge.w;
        if (alt < dist[edge.to]) {
          dist[edge.to] = alt;
          prev[edge.to] = u;
        }
      }
    }
    const path = [];
    let cur = endId;
    while (cur) {
      path.unshift(cur);
      cur = prev[cur];
    }
    return { path, dist: Number.isFinite(dist[endId]) ? dist[endId] : 60 };
  }

  let scale = 1;
  let navigating = false;
  let activeSteps = [];
  let activeStepIndex = 0;
  let activePathNodes = [];

  function getSelectedLecturer() {
    const id = parseInt(targetSelect.value, 10);
    return lecturers.find(l => l.id === id) || lecturers[0];
  }

  function renderStepsUI() {
    const listEl = document.getElementById('stepList');
    listEl.innerHTML = activeSteps.map((s, idx) =>
      `<li class="${idx === activeStepIndex ? 'active' : ''}">${s}</li>`
    ).join('');
    document.getElementById('nextStep').textContent = activeSteps[activeStepIndex] || 'Selesai';
  }

  function calculateRoute(isReroute = false) {
    const from = startBuilding.value;
    const fromFloor = parseInt(startFloor.value, 10);
    const areaText = startArea.options[startArea.selectedIndex].text;
    const target = getSelectedLecturer();
    const to = target.building || 'B';
    const toFloor = parseInt(target.floor || 2, 10);

    const a = nodes[from] || nodes.A;
    const b = nodes[to] || nodes.B;
    const { path, dist: outdoorDist } = shortestPath(from, to);
    activePathNodes = path.map(id => nodes[id]);

    // Update highlight gedung terpilih di SVG
    document.querySelectorAll('.campus-building').forEach(el => {
      el.classList.toggle('selected', el.dataset.building === from || el.dataset.building === to);
    });

    currentMarker.setAttribute('transform', `translate(${a.x} ${a.y})`);
    targetMarker.setAttribute('transform', `translate(${b.x} ${b.y})`);
    if (targetMarkerText) {
      targetMarkerText.textContent = `TUJUAN · ${target.building_name.toUpperCase()}`;
    }

    document.getElementById('currentPlace').textContent = `Gedung ${from}`;
    document.getElementById('currentDetail').textContent = `Lantai ${fromFloor} · ${areaText}`;

    const dAttr = activePathNodes.map((p, idx) => `${idx === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
    routePath.setAttribute('d', from === to ? `M ${a.x} ${a.y} L ${a.x} ${a.y - 24}` : dAttr);

    const floorDiff = Math.abs(toFloor - fromFloor);
    const totalMeters = Math.max(15, Math.round(outdoorDist + floorDiff * 14 + 18));
    const minutes = Math.max(1, Math.round(totalMeters / 55));

    document.getElementById('distance').textContent = `± ${totalMeters} m`;
    document.getElementById('duration').textContent = `± ${minutes} menit`;

    const floorInstruction = fromFloor === toFloor
      ? `Tetap di Lantai ${toFloor}`
      : (fromFloor < toFloor
        ? `Naik melalui tangga/lift ke Lantai ${toFloor}`
        : `Turun melalui tangga/lift ke Lantai ${toFloor}`);

    const crossText = from === to
      ? `Anda sudah berada di ${target.building_name}`
      : `Ikuti jalur kampus dari Gedung ${from} ke ${target.building_name} (± ${outdoorDist} m)`;

    activeSteps = [
      `Mulai dari ${areaText.toLowerCase()} Gedung ${from} (Lt. ${fromFloor})`,
      crossText,
      `${floorInstruction} di ${target.building_name}`,
      `Masuk ${target.room_number} dan menuju meja ${target.desk} (${target.name})`,
    ];
    activeStepIndex = 0;

    if (isReroute && navigating) {
      document.getElementById('navStateLabel').textContent = 'RUTE DIHITUNG ULANG';
    } else {
      document.getElementById('navStateLabel').textContent = navigating ? `LANGKAH 1 / ${activeSteps.length}` : 'NEXT STEP';
    }
    renderStepsUI();

    document.getElementById('roomMapLink').href = `${base}/mahasiswa/map.php?room=${encodeURIComponent(target.room_number)}&desk=${encodeURIComponent(target.desk)}`;
    document.getElementById('room3dLink').href = `${base}/mahasiswa/3d.php?room=${encodeURIComponent(target.room_number)}&desk=${encodeURIComponent(target.desk)}`;

    if (typeof window.updateCampus3D === 'function') {
      window.updateCampus3D(from, to, activePathNodes);
    }
  }

  function setNav(on) {
    navigating = on;
    document.body.classList.toggle('navigation-active', on);
    document.getElementById('startNavigation').disabled = on;
    document.getElementById('endNavigation').disabled = !on;
    document.getElementById('nextNavStep').disabled = !on;
    if (on) {
      activeStepIndex = 0;
      document.getElementById('navStateLabel').textContent = `LANGKAH 1 / ${activeSteps.length}`;
      renderStepsUI();
    } else {
      document.getElementById('navStateLabel').textContent = 'NAVIGASI SELESAI';
      activeStepIndex = 0;
      const a = nodes[startBuilding.value] || nodes.A;
      currentMarker.setAttribute('transform', `translate(${a.x} ${a.y})`);
      renderStepsUI();
    }
  }

  document.getElementById('nextNavStep').onclick = () => {
    if (!navigating) return;
    if (activeStepIndex < activeSteps.length - 1) {
      activeStepIndex++;
      document.getElementById('navStateLabel').textContent = `LANGKAH ${activeStepIndex + 1} / ${activeSteps.length}`;
      // Gerakkan marker simulasi mendekati tujuan
      const ratio = activeStepIndex / (activeSteps.length - 1);
      const idx = Math.min(activePathNodes.length - 1, Math.round(ratio * (activePathNodes.length - 1)));
      const pt = activePathNodes[idx];
      if (pt) currentMarker.setAttribute('transform', `translate(${pt.x} ${pt.y})`);
      renderStepsUI();
    } else {
      document.getElementById('navStateLabel').textContent = 'TIBA DI TUJUAN';
      document.getElementById('nextStep').textContent = 'Anda tiba! Buka Denah 2D atau 3D untuk posisi meja.';
    }
  };

  // Klik gedung di SVG mengubah lokasi awal & memicu reroute
  document.querySelectorAll('.campus-building').forEach(bEl => {
    bEl.addEventListener('click', () => {
      const code = bEl.dataset.building;
      if (code && startBuilding.querySelector(`option[value="${code}"]`)) {
        startBuilding.value = code;
        calculateRoute(true);
      }
    });
  });

  document.getElementById('applyRoute').onclick = () => calculateRoute(true);
  startBuilding.onchange = () => calculateRoute(true);
  startFloor.onchange = () => calculateRoute(true);
  startArea.onchange = () => calculateRoute(true);
  targetSelect.onchange = () => calculateRoute(true);
  document.getElementById('startNavigation').onclick = () => setNav(true);
  document.getElementById('endNavigation').onclick = () => setNav(false);

  document.getElementById('useRealLocation').onclick = () => {
    const message = document.getElementById('locationMessage');
    if (!navigator.geolocation) {
      message.textContent = 'GPS tidak tersedia di browser ini. Gunakan lokasi simulasi.';
      return;
    }
    message.textContent = 'Meminta izin lokasi perangkat…';
    navigator.geolocation.getCurrentPosition(
      pos => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        // Pemetaan simulasi sederhana ke salah satu gedung bila diaktifkan
        const buildings = ['A', 'B', 'C', 'D', 'LAB'];
        const mapped = buildings[Math.abs(Math.round((lat + lng) * 1000)) % buildings.length];
        startBuilding.value = mapped;
        calculateRoute(true);
        message.textContent = `Koordinat GPS (${lat.toFixed(5)}, ${lng.toFixed(5)}) dipetakan ke simulasi Gedung ${mapped}. Untuk indoor presisi tetap perlu QR/BLE.`;
        document.getElementById('lastUpdated').textContent = 'GPS · baru saja';
      },
      () => {
        message.textContent = 'Izin lokasi ditolak atau tidak tersedia. Lokasi simulasi tetap digunakan.';
      }
    );
  };

  document.getElementById('campusZoomIn').onclick = () => {
    scale = Math.min(1.4, +(scale + 0.1).toFixed(2));
    campusMap.style.transform = `scale(${scale})`;
    document.getElementById('campusZoom').textContent = Math.round(scale * 100) + '%';
  };
  document.getElementById('campusZoomOut').onclick = () => {
    scale = Math.max(0.8, +(scale - 0.1).toFixed(2));
    campusMap.style.transform = `scale(${scale})`;
    document.getElementById('campusZoom').textContent = Math.round(scale * 100) + '%';
  };

  calculateRoute(false);
})();
