<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');
require __DIR__ . '/../includes/data.php';

$notice = '';
$error = '';
$buildings = demo_buildings();
$rooms = demo_rooms();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        $store = load_store();

        if ($action === 'add' || $action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $field = trim($_POST['field'] ?? '');
            $building = trim($_POST['building'] ?? 'B');
            $floor = max(1, (int)($_POST['floor'] ?? 2));
            $roomNumber = strtoupper(trim($_POST['room_number'] ?? 'R-201'));
            $desk = strtoupper(trim($_POST['desk'] ?? ''));
            $attendance = $_POST['attendance'] ?? 'Hadir';
            $busy = $_POST['busy'] ?? 'Tersedia';

            // Validasi duplikasi meja pada ruangan yang sama
            $conflict = false;
            foreach ($store['lecturers'] as $existing) {
                if ((int)$existing['id'] !== $id && strcasecmp($existing['room_number'], $roomNumber) === 0 && strcasecmp($existing['desk'], $desk) === 0) {
                    $conflict = true;
                    break;
                }
            }

            if ($name === '' || $email === '' || $field === '' || $desk === '') {
                $error = 'Mohon lengkapi nama, email, bidang keahlian, dan kode meja.';
            } elseif ($conflict) {
                $error = "Meja {$desk} di ruangan {$roomNumber} sudah ditempati dosen lain.";
            } else {
                if ($action === 'add') {
                    $nextId = $store['lecturers'] ? max(array_column($store['lecturers'], 'id')) + 1 : 1;
                    $store['lecturers'][] = [
                        'id' => $nextId,
                        'name' => $name,
                        'code' => 'DSN-' . str_pad((string)$nextId, 3, '0', STR_PAD_LEFT),
                        'email' => $email,
                        'field' => $field,
                        'building' => $building,
                        'floor' => $floor,
                        'room_number' => $roomNumber,
                        'desk' => $desk,
                        'attendance' => $attendance,
                        'busy' => $busy,
                        'updated' => date('H:i'),
                        'schedule' => [],
                    ];
                    save_store($store);
                    log_activity($_SESSION['user']['email'], 'admin', 'Tambah Dosen', "{$name} ditempatkan di {$roomNumber} meja {$desk}.");
                    $notice = "Dosen {$name} berhasil ditambahkan.";
                } else {
                    foreach ($store['lecturers'] as &$item) {
                        if ((int)$item['id'] === $id) {
                            $item['name'] = $name;
                            $item['email'] = $email;
                            $item['field'] = $field;
                            $item['building'] = $building;
                            $item['floor'] = $floor;
                            $item['room_number'] = $roomNumber;
                            $item['desk'] = $desk;
                            $item['attendance'] = $attendance;
                            $item['busy'] = $busy;
                            $item['updated'] = date('H:i');
                            break;
                        }
                    }
                    unset($item);
                    save_store($store);
                    log_activity($_SESSION['user']['email'], 'admin', 'Edit Dosen', "Memperbarui data {$name} ({$roomNumber} · {$desk}).");
                    $notice = "Perubahan data {$name} berhasil disimpan.";
                }
            }
        } elseif ($action === 'delete') {
            $delId = (int)($_POST['id'] ?? 0);
            $store['lecturers'] = array_values(array_filter($store['lecturers'], fn($x) => (int)$x['id'] !== $delId));
            save_store($store);
            log_activity($_SESSION['user']['email'], 'admin', 'Hapus Dosen', "Menghapus dosen ID {$delId}.");
            $notice = 'Data dosen berhasil dihapus.';
        }
    }
}

$lecturers = demo_lecturers();
$editTarget = !empty($_GET['edit']) ? lecturer_by_id((int)$_GET['edit']) : null;

$pageTitle = 'Kelola dosen';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/admin-sidebar.php'; ?></aside>
  <section class="app-content">
    <a href="<?= e(url('/admin/dashboard.php')) ?>" class="back-link">← Kembali ke dashboard</a>
    <div class="page-heading">
      <div>
        <p class="eyebrow">LECTURER DIRECTORY</p>
        <h1>Kelola dosen &amp; penempatan</h1>
        <p class="muted">Tambah, ubah, dan tempatkan dosen pada gedung, lantai, ruangan, serta meja.</p>
      </div>
    </div>

    <?php if ($notice): ?><div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger" style="margin-bottom:18px"><?= e($error) ?></div><?php endif; ?>

    <div class="panel" style="margin-bottom:18px">
      <div class="panel-head">
        <h2><?= $editTarget ? 'Edit dosen: ' . e($editTarget['name']) : 'Tambah dosen baru' ?></h2>
        <?php if ($editTarget): ?>
          <a class="text-link" href="<?= e(url('/admin/lecturers.php')) ?>">Batal edit</a>
        <?php endif; ?>
      </div>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editTarget ? 'edit' : 'add' ?>">
        <?php if ($editTarget): ?>
          <input type="hidden" name="id" value="<?= (int)$editTarget['id'] ?>">
        <?php endif; ?>

        <label>Nama lengkap
          <input name="name" placeholder="Nama lengkap" required value="<?= e($editTarget['name'] ?? '') ?>">
        </label>
        <label>Email institusi
          <input type="email" name="email" placeholder="nama@asia.ac.id" required value="<?= e($editTarget['email'] ?? '') ?>">
        </label>
        <label>Bidang keahlian
          <input name="field" placeholder="Artificial Intelligence" required value="<?= e($editTarget['field'] ?? '') ?>">
        </label>
        <label>Gedung
          <select name="building">
            <?php foreach ($buildings as $b): ?>
              <option value="<?= e($b['code']) ?>" <?= ($editTarget['building'] ?? 'B') === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Lantai
          <select name="floor">
            <?php foreach ([1, 2, 3] as $n): ?>
              <option value="<?= $n ?>" <?= (int)($editTarget['floor'] ?? 2) === $n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Ruangan
          <select name="room_number">
            <?php foreach ($rooms as $r): ?>
              <option value="<?= e($r['number']) ?>" <?= ($editTarget['room_number'] ?? 'R-201') === $r['number'] ? 'selected' : '' ?>><?= e($r['number']) ?> · <?= e($r['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Kode meja
          <input name="desk" placeholder="Contoh: B2 / M2" required value="<?= e($editTarget['desk'] ?? '') ?>">
        </label>
        <label>Kehadiran
          <select name="attendance">
            <?php foreach (['Hadir', 'Tidak hadir', 'Tidak diketahui'] as $v): ?>
              <option value="<?= e($v) ?>" <?= ($editTarget['attendance'] ?? 'Hadir') === $v ? 'selected' : '' ?>><?= e($v) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Kesibukan
          <select name="busy">
            <?php foreach (['Tersedia', 'Sibuk'] as $v): ?>
              <option value="<?= e($v) ?>" <?= ($editTarget['busy'] ?? 'Tersedia') === $v ? 'selected' : '' ?>><?= e($v) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <div style="display:flex;align-items:end">
          <button class="btn btn-primary btn-full" type="submit"><?= $editTarget ? 'Simpan perubahan' : 'Simpan dosen' ?></button>
        </div>
      </form>
    </div>

    <div class="panel">
      <div class="panel-head">
        <h2>Daftar dosen</h2>
        <span class="muted"><?= count($lecturers) ?> data</span>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama</th><th>Bidang</th><th>Lokasi</th><th>Meja</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($lecturers as $l): ?>
              <tr>
                <td><b><?= e($l['name']) ?></b><small><?= e($l['code']) ?> · <?= e($l['email']) ?></small></td>
                <td><?= e($l['field']) ?></td>
                <td><?= e($l['building_name']) ?> · Lt.<?= (int)$l['floor'] ?> · <?= e($l['room_number']) ?></td>
                <td><span class="desk-tag"><?= e($l['desk']) ?></span></td>
                <td><span class="status-badge <?= e(status_badge_class($l['attendance'])) ?>"><i></i><?= e($l['attendance']) ?></span></td>
                <td style="display:flex;gap:8px;align-items:center">
                  <a class="icon-btn" href="<?= e(url('/admin/lecturers.php?edit=' . (int)$l['id'])) ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus data dosen ini?')" style="margin:0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
                    <button class="icon-btn danger" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
