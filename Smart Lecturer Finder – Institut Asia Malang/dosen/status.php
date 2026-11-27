<?php
require __DIR__ . '/../includes/auth.php';
require_login('lecturer');
require __DIR__ . '/../includes/data.php';

$userEmail = $_SESSION['user']['email'];
$l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && $l) {
    $attendance = $_POST['attendance'] ?? 'Hadir';
    $busy = $_POST['busy'] ?? 'Tersedia';
    $store = load_store();
    foreach ($store['lecturers'] as &$item) {
        if ((int)$item['id'] === (int)$l['id']) {
            $item['attendance'] = $attendance;
            $item['busy'] = $busy;
            $item['updated'] = date('H:i');
            break;
        }
    }
    unset($item);
    save_store($store);
    log_activity($userEmail, 'lecturer', 'Update Status & Kehadiran', "{$l['name']} -> {$attendance} / {$busy}");
    $l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
    $notice = 'Status kehadiran dan kesibukan berhasil disimpan.';
}

$pageTitle = 'Status dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/dosen-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LECTURER PORTAL</p>
        <h1>Status &amp; lokasi saya</h1>
        <p class="muted">Perubahan status tersimpan dan langsung terlihat di pencarian mahasiswa.</p>
      </div>
    </div>

    <?php if ($notice): ?>
      <div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div>
    <?php endif; ?>

    <div class="profile-dashboard">
      <div class="panel profile-card">
        <div class="detail-avatar avatar"><?= e(strtoupper(substr($l['name'], 0, 1))) ?></div>
        <h2><?= e($l['name']) ?></h2>
        <p class="muted"><?= e($l['code']) ?> · <?= e($l['field']) ?></p>
        <div class="profile-desk">
          <small>PENEMPATAN</small>
          <strong><?= e($l['desk']) ?></strong>
          <span><?= e($l['building_name']) ?> · Lantai <?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?></span>
        </div>
      </div>

      <div class="panel">
        <p class="eyebrow">UPDATE STATUS</p>
        <h2>Informasi yang terlihat mahasiswa</h2>
        <form method="post" class="form-stack">
          <?= csrf_field() ?>
          <label>Status kehadiran
            <select name="attendance">
              <?php foreach (['Hadir', 'Tidak hadir', 'Tidak diketahui'] as $opt): ?>
                <option value="<?= e($opt) ?>" <?= $l['attendance'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Status kesibukan
            <select name="busy">
              <?php foreach (['Tersedia', 'Sibuk'] as $opt): ?>
                <option value="<?= e($opt) ?>" <?= $l['busy'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="btn btn-primary" type="submit">Simpan status</button>
        </form>
        <div class="alert alert-info">Terakhir diperbarui pukul <?= e($l['updated']) ?>. Status sibuk tidak sama dengan tidak hadir.</div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
