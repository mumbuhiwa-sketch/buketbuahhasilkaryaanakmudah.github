<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'clear' && verify_csrf()) {
    $store = load_store();
    $email = $_SESSION['user']['email'];
    $store['search_history'] = array_values(array_filter($store['search_history'] ?? [], fn($h) => ($h['user_email'] ?? '') !== $email));
    save_store($store);
    redirect_to('/mahasiswa/history.php');
}

$history = user_search_history($_SESSION['user']['email']);
$pageTitle = 'Riwayat pencarian';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SEARCH HISTORY</p>
        <h1>Riwayat pencarian</h1>
        <p class="muted">Daftar pencarian dan tujuan navigasi terakhir Anda.</p>
      </div>
      <?php if ($history): ?>
        <form method="post" onsubmit="return confirm('Bersihkan seluruh riwayat pencarian?')">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="clear">
          <button class="btn btn-light btn-sm" type="submit">Bersihkan riwayat</button>
        </form>
      <?php endif; ?>
    </div>

    <div class="panel activity">
      <?php if (!$history): ?>
        <p class="muted">Riwayat pencarian Anda kosong. Gunakan menu <a class="text-link" href="<?= e(url('/mahasiswa/search.php')) ?>">Cari Dosen</a> untuk memulai.</p>
      <?php else: ?>
        <?php foreach ($history as $i => $h): ?>
          <div style="justify-content:space-between;align-items:center">
            <div style="display:flex;gap:12px">
              <span class="activity-dot <?= $i > 0 ? 'faded' : '' ?>"></span>
              <p>
                <b><?= e($h['lecturer_name']) ?> (<?= e($h['desk']) ?>)</b>
                <small><?= e($h['action']) ?> · <?= e($h['building_name']) ?> · <?= e($h['room_number']) ?> · <?= e($h['timestamp']) ?></small>
              </p>
            </div>
            <?php if (!empty($h['lecturer_id'])): ?>
              <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/campus-map.php?lecturer=' . (int)$h['lecturer_id'])) ?>">Navigasi lagi →</a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
