<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$buildings = demo_buildings();
$qrList = qr_locations();
$notice = '';

if (!isset($_SESSION['my_location'])) {
    $_SESSION['my_location'] = [
        'building' => 'A',
        'floor' => 1,
        'area' => 'entrance',
        'source' => 'simulation',
        'label' => 'Pintu utama',
        'updated' => date('H:i'),
    ];
}

if (isset($_GET['qr'])) {
    $qr = qr_by_code(trim($_GET['qr']));
    if ($qr) {
        $_SESSION['my_location'] = [
            'building' => $qr['building'],
            'floor' => (int)$qr['floor'],
            'area' => $qr['area'],
            'source' => 'qr',
            'label' => $qr['label'],
            'updated' => date('H:i'),
        ];
        $notice = "Lokasi diperbarui melalui QR Checkpoint simulasi: {$qr['code']} ({$qr['label']}).";
    } else {
        $notice = 'Kode QR tidak ditemukan pada daftar checkpoint simulasi.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? 'sim';
    if ($action === 'qr') {
        $qr = qr_by_code(trim($_POST['qr_code'] ?? ''));
        if ($qr) {
            $_SESSION['my_location'] = [
                'building' => $qr['building'],
                'floor' => (int)$qr['floor'],
                'area' => $qr['area'],
                'source' => 'qr',
                'label' => $qr['label'],
                'updated' => date('H:i'),
            ];
            $notice = "Check-in QR berhasil: {$qr['label']}. Peta Kampus akan memakai titik ini.";
        }
    } else {
        $bCode = $_POST['building'] ?? 'A';
        $fl = max(1, min(3, (int)($_POST['floor'] ?? 1)));
        $ar = $_POST['area'] ?? 'entrance';
        $areaLabels = ['entrance' => 'Pintu utama', 'stair' => 'Dekat tangga', 'corridor' => 'Lorong utama'];
        $_SESSION['my_location'] = [
            'building' => $bCode,
            'floor' => $fl,
            'area' => $ar,
            'source' => 'simulation',
            'label' => $areaLabels[$ar] ?? 'Pintu utama',
            'updated' => date('H:i'),
        ];
        $notice = 'Lokasi simulasi disimpan dan otomatis tersinkron ke Peta Kampus.';
    }
}

$loc = $_SESSION['my_location'];
$curB = building_by_code($loc['building']) ?? $buildings[0];

$pageTitle = 'Lokasi saya';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LOCATION SERVICES · SIMULASI</p>
        <h1>Lokasi saya</h1>
        <p class="muted">Atur posisi awal Anda (Simulasi, QR Checkpoint, atau uji GPS luar ruang) untuk digunakan di Peta Kampus.</p>
      </div>
      <a class="btn btn-primary" href="<?= e(url('/mahasiswa/campus-map.php')) ?>">Buka Peta Kampus <span>↗</span></a>
    </div>

    <?php if ($notice): ?>
      <div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div>
    <?php endif; ?>

    <div class="location-grid">
      <div class="location-card">
        <span class="eyebrow">STATUS LOKASI AKTIF</span>
        <h2 id="place"><?= e($curB['name']) ?></h2>
        <p id="detail">Lantai <?= (int)$loc['floor'] ?> · <?= e($loc['label']) ?></p>
        <div class="coordinate-row">
          <span>SUMBER: <?= e(strtoupper($loc['source'])) ?></span>
          <span id="updated">Update <?= e($loc['updated']) ?></span>
        </div>
      </div>

      <div class="panel">
        <p class="eyebrow">ATUR LOKASI SIMULASI</p>
        <h2>Tentukan titik awal</h2>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="sim">
          <div class="form-grid">
            <label>Gedung
              <select name="building" id="building">
                <?php foreach ($buildings as $b): ?>
                  <option value="<?= e($b['code']) ?>" <?= $loc['building'] === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Lantai
              <select name="floor" id="floor">
                <?php foreach ([1, 2, 3] as $n): ?>
                  <option value="<?= $n ?>" <?= (int)$loc['floor'] === $n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Area
              <select name="area" id="area">
                <option value="entrance" <?= $loc['area'] === 'entrance' ? 'selected' : '' ?>>Pintu utama</option>
                <option value="stair" <?= $loc['area'] === 'stair' ? 'selected' : '' ?>>Dekat tangga</option>
                <option value="corridor" <?= $loc['area'] === 'corridor' ? 'selected' : '' ?>>Lorong utama</option>
              </select>
            </label>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button class="btn btn-primary" type="submit">Simpan Lokasi Simulasi</button>
            <button class="btn btn-light" type="button" id="gps">Uji Deteksi GPS</button>
          </div>
        </form>

        <form method="post" style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);display:flex;gap:8px;align-items:end;flex-wrap:wrap">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="qr">
          <label style="flex:1;min-width:200px">Simulasi Scan QR Checkpoint
            <select name="qr_code">
              <?php foreach ($qrList as $q): ?>
                <option value="<?= e($q['code']) ?>"><?= e($q['code']) ?> — <?= e($q['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="btn btn-light" type="submit">Terapkan QR</button>
        </form>

        <p class="microcopy" id="message">GPS hanya memberikan koordinat luar ruang. Untuk penentuan lantai/ruangan akurat diperlukan QR Code, BLE Beacon, Wi-Fi, atau IoT.</p>
      </div>
    </div>
  </section>
</main>
<script>
document.getElementById('gps').onclick = function () {
  const m = document.getElementById('message');
  if (!navigator.geolocation) {
    m.textContent = 'Browser tidak mendukung GPS. Gunakan lokasi simulasi atau QR checkpoint.';
    return;
  }
  m.textContent = 'Meminta izin lokasi perangkat…';
  navigator.geolocation.getCurrentPosition(
    p => {
      m.textContent = `Koordinat luar ruang: ${p.coords.latitude.toFixed(5)}, ${p.coords.longitude.toFixed(5)} (akurasi ±${Math.round(p.coords.accuracy)}m). Gunakan menu simulasi/QR untuk menentukan lantai.`;
    },
    () => {
      m.textContent = 'Izin GPS ditolak atau tidak tersedia. Lokasi simulasi tetap digunakan.';
    }
  );
};
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
