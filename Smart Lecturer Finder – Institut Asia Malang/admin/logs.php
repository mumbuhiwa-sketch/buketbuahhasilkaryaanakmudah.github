<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');
require __DIR__ . '/../includes/data.php';

$notice = '';
$buildings = demo_buildings();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    $store = load_store();
    if ($action === 'add_qr') {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $building = trim($_POST['building'] ?? 'A');
        $floor = max(1, (int)($_POST['floor'] ?? 1));
        $area = $_POST['area'] ?? 'entrance';
        $label = trim($_POST['label'] ?? '');
        if ($code !== '' && $label !== '') {
            $store['qr_locations'][] = compact('code', 'building', 'floor', 'area', 'label');
            save_store($store);
            log_activity($_SESSION['user']['email'], 'admin', 'Tambah QR Checkpoint', "{$code} ({$label})");
            $notice = "QR Checkpoint {$code} ditambahkan.";
        }
    } elseif ($action === 'delete_qr') {
        $code = $_POST['code'] ?? '';
        $store['qr_locations'] = array_values(array_filter($store['qr_locations'] ?? [], fn($q) => $q['code'] !== $code));
        save_store($store);
        $notice = "QR {$code} dihapus.";
    }
}

$qrList = qr_locations();
$logs = activity_logs();
$searches = load_store()['search_history'] ?? [];

$pageTitle = 'Aktivitas & QR Code';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/admin-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">MONITORING &amp; QR CHECKPOINTS</p>
        <h1>Log aktivitas &amp; QR lokasi</h1>
        <p class="muted">Pantau aktivitas sistem, riwayat pencarian, dan kelola titik QR checkpoint simulasi.</p>
      </div>
    </div>

    <?php if ($notice): ?><div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div><?php endif; ?>

    <div class="panel" style="margin-bottom:18px">
      <h2>Tambah titik QR checkpoint simulasi</h2>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_qr">
        <input name="code" placeholder="Kode QR, misal QR-GD-A2" required>
        <select name="building">
          <?php foreach ($buildings as $b): ?>
            <option value="<?= e($b['code']) ?>"><?= e($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="floor">
          <option value="1">Lantai 1</option>
          <option value="2">Lantai 2</option>
          <option value="3">Lantai 3</option>
        </select>
        <select name="area">
          <option value="entrance">Pintu utama</option>
          <option value="stair">Dekat tangga</option>
          <option value="corridor">Lorong utama</option>
        </select>
        <input name="label" placeholder="Label lokasi QR" required>
        <button class="btn btn-primary" type="submit">Simpan QR</button>
      </form>
    </div>

    <div class="admin-notes">
      <div class="panel table-wrap">
        <div class="panel-head"><h2>Titik QR Simulasi (<?= count($qrList) ?>)</h2></div>
        <table>
          <thead><tr><th>Kode QR</th><th>Lokasi</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($qrList as $q): ?>
              <tr>
                <td><span class="desk-tag"><?= e($q['code']) ?></span></td>
                <td><b><?= e($q['label']) ?></b><small>Gedung <?= e($q['building']) ?> · Lantai <?= (int)$q['floor'] ?></small></td>
                <td>
                  <form method="post" style="margin:0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_qr">
                    <input type="hidden" name="code" value="<?= e($q['code']) ?>">
                    <button class="icon-btn danger" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="panel">
        <div class="panel-head"><h2>Riwayat Aktivitas &amp; Pencarian</h2></div>
        <div class="activity" style="max-height:360px;overflow:auto">
          <?php foreach (array_slice($logs, 0, 12) as $log): ?>
            <div>
              <span class="activity-dot"></span>
              <p><b><?= e($log['action']) ?></b> (<?= e($log['user_email']) ?>)<small><?= e($log['detail']) ?> · <?= e($log['timestamp']) ?></small></p>
            </div>
          <?php endforeach; ?>
        </div>
        <p class="microcopy">Total <?= count($searches) ?> riwayat pencarian mahasiswa tersimpan.</p>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
