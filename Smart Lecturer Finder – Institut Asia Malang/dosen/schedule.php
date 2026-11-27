<?php
require __DIR__ . '/../includes/auth.php';
require_login('lecturer');
require __DIR__ . '/../includes/data.php';

$userEmail = $_SESSION['user']['email'];
$l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && $l) {
    $action = $_POST['action'] ?? '';
    $store = load_store();
    foreach ($store['lecturers'] as &$item) {
        if ((int)$item['id'] === (int)$l['id']) {
            $sched = $item['schedule'] ?? [];
            if ($action === 'add') {
                $day = trim($_POST['day'] ?? 'Senin');
                $time = trim($_POST['time'] ?? '');
                $course = trim($_POST['course'] ?? '');
                if ($time !== '' && $course !== '') {
                    $sched[] = ['day' => $day, 'time' => $time, 'course' => $course];
                    $item['schedule'] = $sched;
                    $notice = 'Jadwal mengajar berhasil ditambahkan.';
                }
            } elseif ($action === 'delete') {
                $idx = (int)($_POST['index'] ?? -1);
                if (isset($sched[$idx])) {
                    array_splice($sched, $idx, 1);
                    $item['schedule'] = array_values($sched);
                    $notice = 'Jadwal mengajar berhasil dihapus.';
                }
            }
            break;
        }
    }
    unset($item);
    save_store($store);
    if ($notice !== '') {
        log_activity($userEmail, 'lecturer', 'Kelola Jadwal', "{$l['name']}: {$notice}");
    }
    $l = lecturer_by_email($userEmail) ?? lecturer_by_id(1);
}

$pageTitle = 'Jadwal Saya';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/dosen-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">TEACHING SCHEDULE</p>
        <h1>Jadwal mengajar saya</h1>
        <p class="muted">Jadwal ini membantu mahasiswa memperkirakan waktu konsultasi Anda.</p>
      </div>
    </div>

    <?php if ($notice): ?>
      <div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div>
    <?php endif; ?>

    <div class="panel" style="margin-bottom:18px">
      <h2>Tambah jadwal mengajar</h2>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <select name="day">
          <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $d): ?>
            <option value="<?= $d ?>"><?= $d ?></option>
          <?php endforeach; ?>
        </select>
        <input name="time" placeholder="Waktu, misal 08:00–10:30" required>
        <input name="course" placeholder="Nama mata kuliah" required>
        <button class="btn btn-primary" type="submit">Tambah jadwal</button>
      </form>
    </div>

    <div class="panel table-wrap">
      <div class="panel-head">
        <h2>Daftar jadwal (<?= count($l['schedule']) ?>)</h2>
      </div>
      <table>
        <thead>
          <tr><th>Hari</th><th>Waktu</th><th>Mata kuliah</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php if (empty($l['schedule'])): ?>
            <tr><td colspan="4" class="muted">Belum ada jadwal mengajar.</td></tr>
          <?php else: ?>
            <?php foreach ($l['schedule'] as $idx => $s): ?>
              <tr>
                <td><b><?= e($s['day']) ?></b></td>
                <td><?= e($s['time']) ?></td>
                <td><?= e($s['course']) ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus jadwal ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="index" value="<?= $idx ?>">
                    <button class="icon-btn danger" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
