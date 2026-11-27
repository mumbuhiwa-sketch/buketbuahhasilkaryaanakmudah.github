(function () {
  const svg = document.getElementById('floorMap');
  const viewport = document.getElementById('floorViewport');
  const deskLayer = document.getElementById('desks');
  const archLayer = document.getElementById('roomArchitecture');
  const routePath = document.getElementById('routePath');
  if (!svg || !deskLayer || !archLayer || !routePath) return;

  const base = window.APP_BASE || '';
  const room = window.currentRoom || { number: 'R-201', name: 'Ruang Dosen Utama', type: 'Ruang Dosen', capacity: 24 };
  const roomLecturers = window.roomLecturers || [];
  const allLecturers = window.allLecturers || [];

  const positions = {};
  const cols = [190, 370, 630, 810];
  const rows = [90, 165, 230, 390, 465, 540];

  function drawArchitecture() {
    if (room.number === 'R-201') {
      archLayer.innerHTML = `
        <rect x="30" y="250" width="940" height="120" fill="#eef3f8"/>
        <rect x="30" y="250" width="940" height="4" fill="#dbe4ed"/>
        <rect x="30" y="366" width="940" height="4" fill="#dbe4ed"/>
        <text x="500" y="316" text-anchor="middle" class="svg-label">LORONG UTAMA</text>
        <rect x="450" y="27" width="100" height="12" fill="#f7f9fc"/>
        <text x="500" y="20" text-anchor="middle" class="svg-small">PAPAN INFORMASI</text>
        <rect x="42" y="270" width="60" height="80" rx="5" fill="#fff" stroke="#b9c8d8"/>
        <text x="72" y="302" text-anchor="middle" class="svg-small">ADMIN</text>
        <text x="72" y="320" text-anchor="middle" class="svg-small">DESK</text>
        <rect x="850" y="270" width="80" height="80" rx="5" fill="#fff" stroke="#b9c8d8"/>
        <text x="890" y="304" text-anchor="middle" class="svg-small">PANTRY</text>
        <text x="890" y="322" text-anchor="middle" class="svg-small">AREA</text>
      `;
    } else {
      archLayer.innerHTML = `
        <rect x="30" y="45" width="940" height="75" fill="#eef3f8"/>
        <text x="500" y="88" text-anchor="middle" class="svg-label">PAPAN TULIS / AREA PRESENTASI · ${room.number}</text>
        <rect x="42" y="270" width="76" height="84" rx="5" fill="#fff" stroke="#b9c8d8"/>
        <text x="80" y="316" text-anchor="middle" class="svg-small">RAK ARSIP</text>
        <rect x="860" y="270" width="90" height="84" rx="5" fill="#fff" stroke="#b9c8d8"/>
        <text x="905" y="316" text-anchor="middle" class="svg-small">MEJA RAPAT</text>
      `;
    }
  }

  function drawDesks() {
    deskLayer.innerHTML = '';
    if (room.number === 'R-201') {
      ['A', 'B', 'C', 'D', 'E', 'F'].forEach((row, ri) => {
        const y = rows[ri];
        for (let c = 1; c <= 4; c++) {
          const x = cols[c - 1];
          const id = row + c;
          positions[id] = { x, y, ri, ci: c - 1 };
          const l = roomLecturers.find(item => item.desk === id) || allLecturers.find(item => item.desk === id);
          const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
          g.classList.add('desk-group');
          g.dataset.desk = id;
          g.setAttribute('transform', `translate(${x - 48},${y - 25})`);
          g.innerHTML = `<rect width="96" height="50" rx="5"/><circle cx="11" cy="11" r="4"/><text x="48" y="30" text-anchor="middle">${id}</text>${l ? `<title>${id} — ${l.name} (${l.attendance})</title>` : ''}`;
          g.addEventListener('click', () => selectDesk(id));
          deskLayer.appendChild(g);
        }
      });
    } else {
      const items = roomLecturers.length ? roomLecturers : [
        { id: 0, name: room.name, field: room.type, desk: 'M1', attendance: 'Tersedia', busy: 'Ruang Aktif' },
      ];
      items.forEach((item, idx) => {
        const ci = idx % 2;
        const ri = Math.floor(idx / 2);
        const x = ci === 0 ? 300 : 700;
        const y = 200 + ri * 120;
        const code = item.desk || ('M' + (idx + 1));
        positions[code] = { x, y, ri, ci };
        const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
        g.classList.add('desk-group');
        g.dataset.desk = code;
        g.setAttribute('transform', `translate(${x - 70},${y - 32})`);
        g.innerHTML = `<rect width="140" height="64" rx="6"/><circle cx="13" cy="13" r="4"/><text x="70" y="37" text-anchor="middle">${code}</text>`;
        g.addEventListener('click', () => selectDesk(code));
        deskLayer.appendChild(g);
      });
      // Tambah kursi simulasi visual bila ruang kelas/lab tanpa dosen
      if (!roomLecturers.length) {
        [1, 2, 3, 4].forEach(n => {
          const rx = n % 2 === 1 ? 260 : 740;
          const ry = n <= 2 ? 360 : 460;
          const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
          g.innerHTML = `<rect x="${rx - 80}" y="${ry - 22}" width="160" height="44" rx="6" fill="#fff" stroke="#cbd5e1" stroke-width="2"/><text x="${rx}" y="${ry + 5}" text-anchor="middle" class="svg-small">AREA ${n}</text>`;
          deskLayer.appendChild(g);
        });
      }
    }
  }

  function buildCollisionFreePath(target) {
    const start = { x: 500, y: 580 };
    if (room.number !== 'R-201') {
      return `M ${start.x} ${start.y} L ${start.x} ${target.y} L ${target.x} ${target.y}`;
    }
    const { x, y, ri, ci } = target;
    // Lorong horizontal aman per baris:
    // A/B (ri 0,1) masuk lewat celah A-B (y=128)
    // C/D (ri 2,3) masuk lewat lorong utama (y=310)
    // E (ri 4) masuk lewat celah D-E (y=428)
    // F (ri 5) masuk lewat celah E-F (y=503)
    const approachYMap = [128, 128, 310, 310, 428, 503];
    const corridorY = approachYMap[ri] ?? 310;

    // Untuk kolom tengah (B/C inner cols: ci 1 -> x=370, ci 2 -> x=630),
    // jalur dari lorong tengah x=500 langsung belok ke x tujuan pada baris target (atau via corridorY untuk A/B/E/F)
    if (ci === 1 || ci === 2) {
      if (ri === 0 || ri === 1) {
        return `M ${start.x} ${start.y} L ${start.x} ${y} L ${x} ${y}`;
      }
      return `M ${start.x} ${start.y} L ${start.x} ${y} L ${x} ${y}`;
    }
    // Untuk kolom terluar (ci 0 -> x=190, ci 3 -> x=810), gunakan lorong vertikal x=280 / x=720
    const sideAisleX = ci === 0 ? 280 : 720;
    return `M ${start.x} ${start.y} L ${start.x} ${corridorY} L ${sideAisleX} ${corridorY} L ${sideAisleX} ${y} L ${x} ${y}`;
  }

  function selectDesk(id) {
    const target = positions[id] || Object.values(positions)[0];
    if (!target) return;
    const l = roomLecturers.find(x => x.desk === id) || allLecturers.find(x => x.desk === id && x.room_number === room.number);

    document.querySelectorAll('.desk-group').forEach(g => g.classList.toggle('target', g.dataset.desk === id));
    document.getElementById('destDesk').textContent = id;

    if (l) {
      document.getElementById('destName').textContent = l.name;
      document.getElementById('destField').textContent = l.field;
      document.getElementById('destStatus').innerHTML = `<i class="live-dot"></i> ${l.attendance} · ${l.busy}`;
      document.getElementById('detailLink').href = `${base}/mahasiswa/lecturer-detail.php?id=${l.id}`;
      document.getElementById('campusLink').href = `${base}/mahasiswa/campus-map.php?lecturer=${l.id}`;
    } else {
      document.getElementById('destName').textContent = room.name;
      document.getElementById('destField').textContent = room.type;
    }

    const rowLabel = id[0];
    const sideText = target.x < 500 ? 'kiri' : 'kanan';
    document.getElementById('directions').innerHTML = `
      <li>Mulai dari pintu masuk utama ruang ${room.number}</li>
      <li>Berjalan lurus mengikuti lorong tengah bebas hambatan</li>
      <li>Belok ke ${sideText} menuju lorong kelompok ${rowLabel}</li>
      <li>Tiba di meja tujuan <b>${id}</b></li>
    `;

    const d = buildCollisionFreePath(target);
    routePath.setAttribute('d', d);

    const meters = Math.max(8, Math.round((Math.abs(target.x - 500) + Math.abs(target.y - 580)) / 18));
    document.getElementById('routeDistance').textContent = `± ${meters} m`;
  }

  drawArchitecture();
  drawDesks();
  selectDesk(window.selectedDesk || Object.keys(positions)[0] || 'C2');

  // Zoom & Pan (geser) SVG
  let scale = 1, panX = 0, panY = 0, dragging = false, startX = 0, startY = 0;

  function renderTransform() {
    svg.style.transform = `translate(${panX}px, ${panY}px) scale(${scale})`;
    document.getElementById('zoomLevel').textContent = Math.round(scale * 100) + '%';
  }

  document.getElementById('zoomIn').onclick = () => { scale = Math.min(1.8, +(scale + 0.15).toFixed(2)); renderTransform(); };
  document.getElementById('zoomOut').onclick = () => { scale = Math.max(0.75, +(scale - 0.15).toFixed(2)); if (scale <= 1) { panX = 0; panY = 0; } renderTransform(); };
  document.getElementById('resetMap').onclick = () => { scale = 1; panX = 0; panY = 0; renderTransform(); selectDesk(window.selectedDesk || Object.keys(positions)[0]); };

  if (viewport) {
    viewport.addEventListener('pointerdown', e => {
      if (e.target.closest('.desk-group')) return;
      dragging = true;
      startX = e.clientX - panX;
      startY = e.clientY - panY;
      viewport.setPointerCapture(e.pointerId);
    });
    viewport.addEventListener('pointermove', e => {
      if (!dragging) return;
      panX = Math.max(-240, Math.min(240, e.clientX - startX));
      panY = Math.max(-180, Math.min(180, e.clientY - startY));
      renderTransform();
    });
    viewport.addEventListener('pointerup', () => { dragging = false; });
  }
})();
