<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');
require __DIR__ . '/../includes/data.php';

$store = load_store();
$lecturers = demo_lecturers();
$rooms = demo_rooms();
$buildings = demo_buildings();
$logs = array_slice(activity_logs(), 0, 6);
$searches = $store['search_history'] ?? [];

$r201Lecturers = array_filter($lecturers, fn($l) => $l['room_number'] === 'R-201');
$presentCount = count(array_filter($lecturers, fn($l) => $l['attendance'] === 'Hadir'));

$pageTitle = 'Admin dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/admin-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>Control center</h1>
        <p class="muted">Pantau dan kelola seluruh data dosen, gedung, ruangan, dan aktivitas sistem.</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn-light" href="<?= e(url('/admin/locations.php')) ?>">Kelola lokasi</a>
        <a class="btn btn-primary" href="<?= e(url('/admin/lecturers.php')) ?>">+ Tambah dosen</a>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <small>TOTAL DOSEN</small>
        <strong><?= count($lecturers) ?></strong>
        <span class="stat-note"><?= $presentCount ?> sedang hadir</span>
      </div>
      <div class="stat-card">
        <small>MEJA R-201 TERISI</small>
        <strong><?= count($r201Lecturers) ?> / 24</strong>
        <span class="stat-note"><?= count($buildings) ?> gedung · <?= count($rooms) ?> ruangan</span>
      </div>
      <div class="stat-card">
        <small>RIWAYAT PENCARIAN</small>
        <strong><?= count($searches) ?></strong>
        <span class="stat-note">Tercatat pada penyimpanan sistem</span>
      </div>
    </div>

    <div class="panel" id="lecturers">
      <div class="panel-head">
        <div>
          <p class="eyebrow">LECTURER DIRECTORY</p>
          <h2>Data dosen aktif</h2>
        </div>
        <div class="panel-tools">
          <input class="table-search" oninput="filterRows(this.value)" placeholder="Cari dosen, ruang, meja...">
          <a class="btn btn-light btn-sm" href="<?= e(url('/admin/lecturers.php')) ?>">Kelola penuh →</a>
        </div>
      </div>
      <div class="table-wrap">
        <table id="lecturerTable">
          <thead>
            <tr><th>Nama dosen</th><th>Kode</th><th>Bidang</th><th>Lokasi</th><th>Meja</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($lecturers as $l): ?>
              <tr>
                <td><b><?= e($l['name']) ?></b><small><?= e($l['email']) ?></small></td>
                <td><?= e($l['code']) ?></td>
                <td><?= e($l['field']) ?></td>
                <td><?= e($l['building_name']) ?> · Lt.<?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?></td>
                <td><span class="desk-tag"><?= e($l['desk']) ?></span></td>
                <td><span class="status-badge <?= e(status_badge_class($l['attendance'])) ?>"><i></i><?= e($l['attendance']) ?></span></td>
                <td>
                  <a class="icon-btn" href="<?= e(url('/admin/lecturers.php?edit=' . (int)$l['id'])) ?>" title="Edit">✎ Edit</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="admin-notes" id="activity">
      <div class="panel">
        <div class="panel-head">
          <div>
            <p class="eyebrow">SYSTEM LOGS</p>
            <h2>Aktivitas terbaru</h2>
          </div>
          <a class="text-link" href="<?= e(url('/admin/logs.php')) ?>">Semua →</a>
        </div>
        <div class="activity">
          <?php foreach ($logs as $i => $log): ?>
            <div>
              <span class="activity-dot <?= $i > 0 ? 'faded' : '' ?>"></span>
              <p><b><?= e($log['action']) ?></b><small><?= e($log['detail']) ?> · <?= e($log['timestamp']) ?></small></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="panel" id="rooms">
        <div class="panel-head">
          <div>
            <p class="eyebrow">QUICK MANAGEMENT</p>
            <h2>Pintasan modul admin</h2>
          </div>
        </div>
        <p class="muted">Perubahan yang Anda simpan pada modul berikut otomatis diperbarui untuk portal Mahasiswa dan Dosen.</p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
          <a class="btn btn-light btn-sm" href="<?= e(url('/admin/lecturers.php')) ?>">Tambah / Edit Dosen</a>
          <a class="btn btn-light btn-sm" href="<?= e(url('/admin/locations.php')) ?>">Gedung &amp; Ruangan</a>
          <a class="btn btn-light btn-sm" href="<?= e(url('/admin/schedules.php')) ?>">Jadwal &amp; Status</a>
          <a class="btn btn-light btn-sm" href="<?= e(url('/admin/logs.php')) ?>">QR Checkpoints</a>
        </div>
      </div>
    </div>
  </section>
</main>
<script>
function filterRows(q) {
  const term = q.toLowerCase();
  document.querySelectorAll('#lecturerTable tbody tr').forEach(r => {
    r.style.display = r.innerText.toLowerCase().includes(term) ? '' : 'none';
  });
}
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
