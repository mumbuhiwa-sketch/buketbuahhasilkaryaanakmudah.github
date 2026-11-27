<?php
require __DIR__ . '/../includes/auth.php';
require_login('lecturer');
require __DIR__ . '/../includes/data.php';

$userEmail = $_SESSION['user']['email'];
$l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && $l) {
    $store = load_store();
    $newBusy = $_POST['busy'] ?? null;
    $newAtt = $_POST['attendance'] ?? null;
    foreach ($store['lecturers'] as &$item) {
        if ((int)$item['id'] === (int)$l['id']) {
            if (in_array($newBusy, ['Tersedia', 'Sibuk'], true)) {
                $item['busy'] = $newBusy;
            }
            if (in_array($newAtt, ['Hadir', 'Tidak hadir', 'Tidak diketahui'], true)) {
                $item['attendance'] = $newAtt;
            }
            $item['updated'] = date('H:i');
            break;
        }
    }
    unset($item);
    save_store($store);
    log_activity($userEmail, 'lecturer', 'Update Status Cepat', "Status {$l['name']} diperbarui.");
    $l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
    $notice = 'Status berhasil diperbarui dan langsung terlihat oleh mahasiswa.';
}

$pageTitle = 'Dashboard dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/dosen-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LECTURER PORTAL</p>
        <h1>Portal Dosen</h1>
        <p class="muted">Kelola status kehadiran, kesibukan, dan jadwal Anda untuk mahasiswa.</p>
      </div>
      <a class="btn btn-light" href="<?= e(url('/dosen/schedule.php')) ?>">Kelola jadwal →</a>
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
          <small>MEJA PENEMPATAN</small>
          <strong><?= e($l['desk']) ?></strong>
          <span><?= e($l['building_name']) ?> · Lantai <?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?></span>
        </div>
      </div>

      <div class="panel">
        <p class="eyebrow">QUICK AVAILABILITY</p>
        <h2>Status saya saat ini</h2>
        <p class="muted">Terakhir diperbarui pukul <?= e($l['updated']) ?>. Klik tombol di bawah untuk memperbarui langsung:</p>

        <form method="post" class="status-switch" style="flex-wrap:wrap">
          <?= csrf_field() ?>
          <button class="status-option <?= $l['busy'] === 'Tersedia' ? 'selected' : '' ?>" type="submit" name="busy" value="Tersedia"><i></i> Tersedia</button>
          <button class="status-option <?= $l['busy'] === 'Sibuk' ? 'selected' : '' ?>" type="submit" name="busy" value="Sibuk"><i></i> Sibuk</button>
        </form>

        <form method="post" class="status-switch" style="margin-top:0;flex-wrap:wrap">
          <?= csrf_field() ?>
          <button class="status-option <?= $l['attendance'] === 'Hadir' ? 'selected' : '' ?>" type="submit" name="attendance" value="Hadir"><i></i> Hadir</button>
          <button class="status-option <?= $l['attendance'] === 'Tidak hadir' ? 'selected' : '' ?>" type="submit" name="attendance" value="Tidak hadir"><i></i> Tidak hadir</button>
          <button class="status-option <?= $l['attendance'] === 'Tidak diketahui' ? 'selected' : '' ?>" type="submit" name="attendance" value="Tidak diketahui"><i></i> Tidak diketahui</button>
        </form>

        <div class="alert alert-info">Status sibuk tidak berarti Anda tidak hadir. Mahasiswa tetap dapat melihat meja dan ruangan Anda.</div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
