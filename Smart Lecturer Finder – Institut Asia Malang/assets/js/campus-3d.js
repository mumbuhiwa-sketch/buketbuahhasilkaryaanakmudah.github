(function () {
  const mount = document.getElementById('campus3dViewer');
  if (!mount) return;
  if (!window.THREE) {
    mount.innerHTML = '<div style="padding:30px;text-align:center;color:#64748b;font-size:12px">Preview 3D memerlukan akses CDN Three.js. Peta 2D di bawah tetap berfungsi penuh.</div>';
    return;
  }

  const scene = new THREE.Scene();
  scene.background = new THREE.Color(0xf4f8fb);
  const camera = new THREE.PerspectiveCamera(35, mount.clientWidth / Math.max(300, mount.clientHeight), 0.1, 200);
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.setSize(mount.clientWidth, Math.max(300, mount.clientHeight));
  mount.appendChild(renderer.domElement);

  scene.add(new THREE.HemisphereLight(0xffffff, 0x718092, 2));
  const sun = new THREE.DirectionalLight(0xffffff, 2);
  sun.position.set(-10, 20, 10);
  scene.add(sun);

  const root = new THREE.Group();
  scene.add(root);

  const mat = c => new THREE.MeshStandardMaterial({ color: c, roughness: 0.8 });
  const box = (x, y, z, w, h, d, c, parent = root) => {
    const o = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat(c));
    o.position.set(x, y, z);
    parent.add(o);
    return o;
  };

  // Tanah & jalan kampus 3D
  box(0, -0.25, 0, 26, 0.5, 18, 0xdce7ef);
  box(0, 0.02, 0, 24, 0.05, 1.8, 0xffffff);
  box(0, 0.02, 0, 1.8, 0.05, 16, 0xffffff);

  const buildingCoords = {
    A: { x: -7, z: -5, color: 0x2563eb, h: 4.2 },
    B: { x: 7, z: -5, color: 0x06b6d4, h: 3.4 },
    C: { x: -7, z: 5, color: 0x16a34a, h: 3.2 },
    D: { x: 7, z: 5, color: 0xf59e0b, h: 3.2 },
    LAB: { x: 0, z: 5.8, color: 0x7c3aed, h: 4.0 },
  };

  Object.entries(buildingCoords).forEach(([code, b]) => {
    box(b.x, b.h / 2, b.z, 4.6, b.h, 4.6, b.color);
    box(b.x, b.h + 0.1, b.z, 3.6, 0.18, 3.6, 0xffffff);
    for (let i = -1; i <= 1; i++) {
      for (let j = -1; j <= 1; j++) {
        box(b.x + i * 1.15, b.h * 0.45, b.z + j * 1.15, 0.5, 0.45, 0.08, 0xe8f3f4);
      }
    }
  });

  const currentMarker = box(-7, 1.0, -2.1, 0.5, 1.5, 0.5, 0x2563eb);
  const targetMarker = box(7, 4.4, -5, 0.6, 1.6, 0.6, 0x06b6d4);
  let targetBaseY = 4.4;

  const routeMat = new THREE.LineDashedMaterial({ color: 0x06b6d4, dashSize: 0.45, gapSize: 0.2 });
  let routeLine = new THREE.Line(
    new THREE.BufferGeometry().setFromPoints([
      new THREE.Vector3(-7, 0.2, -5),
      new THREE.Vector3(0, 0.2, 0),
      new THREE.Vector3(7, 0.2, -5),
    ]),
    routeMat
  );
  routeLine.computeLineDistances();
  root.add(routeLine);

  window.updateCampus3D = function (fromCode, toCode, svgWaypoints) {
    const f = buildingCoords[fromCode] || buildingCoords.A;
    const t = buildingCoords[toCode] || buildingCoords.B;
    currentMarker.position.set(f.x, f.h + 0.9, f.z);
    targetBaseY = t.h + 1.0;
    targetMarker.position.set(t.x, targetBaseY, t.z);

    let pts;
    if (Array.isArray(svgWaypoints) && svgWaypoints.length >= 2) {
      pts = svgWaypoints.map(p => new THREE.Vector3(
        ((p.x - 500) / 500) * 10,
        0.22,
        ((p.y - 310) / 310) * 7
      ));
    } else {
      pts = [
        new THREE.Vector3(f.x, 0.22, f.z),
        new THREE.Vector3(0, 0.22, 0),
        new THREE.Vector3(t.x, 0.22, t.z),
      ];
    }
    root.remove(routeLine);
    routeLine.geometry.dispose();
    routeLine = new THREE.Line(new THREE.BufferGeometry().setFromPoints(pts), routeMat);
    routeLine.computeLineDistances();
    root.add(routeLine);
  };

  let down = false, lx = 0, ly = 0, theta = 0.72, phi = 0.74, radius = 30;
  const render = () => {
    camera.position.set(
      radius * Math.sin(phi) * Math.sin(theta),
      radius * Math.cos(phi),
      radius * Math.sin(phi) * Math.cos(theta)
    );
    camera.lookAt(0, 1, 0);
  };

  renderer.domElement.addEventListener('pointerdown', e => { down = true; lx = e.clientX; ly = e.clientY; });
  addEventListener('pointerup', () => { down = false; });
  renderer.domElement.addEventListener('pointermove', e => {
    if (!down) return;
    theta -= (e.clientX - lx) * 0.01;
    phi = Math.max(0.25, Math.min(1.45, phi + (e.clientY - ly) * 0.01));
    lx = e.clientX;
    ly = e.clientY;
    render();
  });
  renderer.domElement.addEventListener('wheel', e => {
    e.preventDefault();
    radius = Math.max(18, Math.min(44, radius + e.deltaY * 0.03));
    render();
  }, { passive: false });

  render();
  function tick() {
    requestAnimationFrame(tick);
    targetMarker.position.y = targetBaseY + Math.sin(Date.now() * 0.004) * 0.2;
    renderer.render(scene, camera);
  }
  tick();

  addEventListener('resize', () => {
    camera.aspect = mount.clientWidth / Math.max(300, mount.clientHeight);
    camera.updateProjectionMatrix();
    renderer.setSize(mount.clientWidth, Math.max(300, mount.clientHeight));
  });
})();
