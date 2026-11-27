<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');
require __DIR__ . '/../includes/data.php';

$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    $lecturerId = (int)($_POST['lecturer_id'] ?? 0);
    $store = load_store();

    foreach ($store['lecturers'] as &$item) {
        if ((int)$item['id'] === $lecturerId) {
            if ($action === 'status') {
                $item['attendance'] = $_POST['attendance'] ?? $item['attendance'];
                $item['busy'] = $_POST['busy'] ?? $item['busy'];
                $item['updated'] = date('H:i');
                $notice = "Status {$item['name']} diperbarui.";
            } elseif ($action === 'add_schedule') {
                $time = trim($_POST['time'] ?? '');
                $course = trim($_POST['course'] ?? '');
                if ($time !== '' && $course !== '') {
                    $item['schedule'][] = ['day' => $_POST['day'] ?? 'Senin', 'time' => $time, 'course' => $course];
                    $notice = "Jadwal {$item['name']} ditambahkan.";
                }
            } elseif ($action === 'delete_schedule') {
                $idx = (int)($_POST['index'] ?? -1);
                if (isset($item['schedule'][$idx])) {
                    array_splice($item['schedule'], $idx, 1);
                    $item['schedule'] = array_values($item['schedule']);
                    $notice = "Jadwal {$item['name']} dihapus.";
                }
            }
            break;
        }
    }
    unset($item);
    save_store($store);
    if ($notice !== '') {
        log_activity($_SESSION['user']['email'], 'admin', 'Kelola Jadwal/Status', $notice);
    }
}

$lecturers = demo_lecturers();
$pageTitle = 'Jadwal & status dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/admin-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SCHEDULES &amp; AVAILABILITY</p>
        <h1>Manajemen jadwal &amp; status dosen</h1>
        <p class="muted">Perbarui status kehadiran/kesibukan dan tambah jadwal mengajar dosen.</p>
      </div>
    </div>

    <?php if ($notice): ?><div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div><?php endif; ?>

    <div class="panel" style="margin-bottom:18px">
      <h2>Tambah jadwal mengajar dosen</h2>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_schedule">
        <select name="lecturer_id">
          <?php foreach ($lecturers as $l): ?>
            <option value="<?= (int)$l['id'] ?>"><?= e($l['name']) ?> (<?= e($l['desk']) ?>)</option>
          <?php endforeach; ?>
        </select>
        <select name="day">
          <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $d): ?>
            <option value="<?= $d ?>"><?= $d ?></option>
          <?php endforeach; ?>
        </select>
        <input name="time" placeholder="08:00–10:30" required>
        <input name="course" placeholder="Nama mata kuliah" required>
        <button class="btn btn-primary" type="submit">Tambah jadwal</button>
      </form>
    </div>

    <div class="panel table-wrap">
      <table>
        <thead><tr><th>Dosen</th><th>Lokasi</th><th>Ubah Status</th><th>Jadwal</th></tr></thead>
        <tbody>
          <?php foreach ($lecturers as $l): ?>
            <tr>
              <td><b><?= e($l['name']) ?></b><small><?= e($l['code']) ?></small></td>
              <td><?= e($l['building_name']) ?> · <?= e($l['room_number']) ?> · <b><?= e($l['desk']) ?></b></td>
              <td>
                <form method="post" style="display:flex;gap:6px;align-items:center">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="lecturer_id" value="<?= (int)$l['id'] ?>">
                  <select name="attendance" style="margin:0;padding:6px;width:auto">
                    <?php foreach (['Hadir', 'Tidak hadir', 'Tidak diketahui'] as $v): ?>
                      <option value="<?= e($v) ?>" <?= $l['attendance'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <select name="busy" style="margin:0;padding:6px;width:auto">
                    <option value="Tersedia" <?= $l['busy'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Sibuk" <?= $l['busy'] === 'Sibuk' ? 'selected' : '' ?>>Sibuk</option>
                  </select>
                  <button class="btn btn-light btn-sm" type="submit">Simpan</button>
                </form>
              </td>
              <td>
                <?php if (empty($l['schedule'])): ?>
                  <span class="muted">Kosong</span>
                <?php else: ?>
                  <?php foreach ($l['schedule'] as $idx => $s): ?>
                    <div style="display:flex;gap:6px;align-items:center;margin-bottom:4px">
                      <span><?= e($s['day']) ?> <?= e($s['time']) ?> · <?= e($s['course']) ?></span>
                      <form method="post" style="margin:0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete_schedule">
                        <input type="hidden" name="lecturer_id" value="<?= (int)$l['id'] ?>">
                        <input type="hidden" name="index" value="<?= $idx ?>">
                        <button class="icon-btn danger" type="submit" title="Hapus jadwal">×</button>
                      </form>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
