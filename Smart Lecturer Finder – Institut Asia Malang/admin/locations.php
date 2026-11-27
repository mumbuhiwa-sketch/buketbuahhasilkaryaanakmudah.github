<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');
require __DIR__ . '/../includes/data.php';

$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $action = $_POST['action'] ?? '';
        $store = load_store();

        if ($action === 'save_building') {
            $code = strtoupper(trim($_POST['code'] ?? ''));
            $name = trim($_POST['name'] ?? '');
            $type = trim($_POST['type'] ?? 'Akademik');
            $floors = max(1, min(10, (int)($_POST['floors'] ?? 2)));
            $desc = trim($_POST['description'] ?? '');

            if ($code === '' || $name === '') {
                $error = 'Kode dan nama gedung wajib diisi.';
            } else {
                $found = false;
                foreach ($store['buildings'] as &$b) {
                    if ($b['code'] === $code) {
                        $b['name'] = $name;
                        $b['type'] = $type;
                        $b['floors'] = $floors;
                        $b['description'] = $desc;
                        $found = true;
                        break;
                    }
                }
                unset($b);
                if (!$found) {
                    $store['buildings'][] = [
                        'code' => $code,
                        'name' => $name,
                        'type' => $type,
                        'floors' => $floors,
                        'description' => $desc ?: 'Gedung simulasi tambahan.',
                        'svg' => ['x' => 398, 'y' => 80, 'w' => 200, 'h' => 110],
                        'pos3d' => ['x' => 0, 'z' => -5, 'color' => '#2563eb'],
                    ];
                }
                // Sinkronkan lantai gedung
                $store['floors'] = array_values(array_filter($store['floors'], fn($f) => $f['building'] !== $code));
                for ($i = 1; $i <= $floors; $i++) {
                    $store['floors'][] = [
                        'building' => $code,
                        'floor_number' => $i,
                        'name' => 'Lantai ' . $i,
                        'facilities' => $i === 1 ? 'Pintu Utama · Tangga · Lift' : 'Tangga Utama · Lift · Lorong',
                    ];
                }
                save_store($store);
                log_activity($_SESSION['user']['email'], 'admin', 'Kelola Gedung', "Menyimpan {$name} ({$code}).");
                $notice = "Data gedung {$name} berhasil disimpan.";
            }
        } elseif ($action === 'add_room' || $action === 'edit_room') {
            $orig = strtoupper(trim($_POST['orig_number'] ?? ''));
            $number = strtoupper(trim($_POST['number'] ?? ''));
            $name = trim($_POST['name'] ?? '');
            $building = trim($_POST['building'] ?? 'B');
            $floor = max(1, (int)($_POST['floor'] ?? 1));
            $type = trim($_POST['type'] ?? 'Ruang Kelas');
            $capacity = max(1, (int)($_POST['capacity'] ?? 30));
            $desc = trim($_POST['description'] ?? 'Ruangan kampus simulasi.');

            $dup = false;
            foreach ($store['rooms'] as $r) {
                if ($r['number'] === $number && ($action === 'add_room' || $r['number'] !== $orig)) {
                    $dup = true;
                    break;
                }
            }

            if ($number === '' || $name === '') {
                $error = 'Nomor dan nama ruangan wajib diisi.';
            } elseif ($dup) {
                $error = "Nomor ruangan {$number} sudah terdaftar.";
            } else {
                if ($action === 'add_room') {
                    $store['rooms'][] = compact('number', 'name', 'building', 'floor', 'type', 'capacity') + ['description' => $desc];
                    $notice = "Ruangan {$number} berhasil ditambahkan.";
                } else {
                    foreach ($store['rooms'] as &$r) {
                        if ($r['number'] === $orig) {
                            $r = compact('number', 'name', 'building', 'floor', 'type', 'capacity') + ['description' => $desc];
                            break;
                        }
                    }
                    unset($r);
                    $notice = "Ruangan {$number} berhasil diperbarui.";
                }
                save_store($store);
                log_activity($_SESSION['user']['email'], 'admin', 'Kelola Ruangan', $notice);
            }
        } elseif ($action === 'delete_room') {
            $num = $_POST['number'] ?? '';
            $store['rooms'] = array_values(array_filter($store['rooms'], fn($r) => $r['number'] !== $num));
            save_store($store);
            log_activity($_SESSION['user']['email'], 'admin', 'Hapus Ruangan', "Menghapus ruangan {$num}.");
            $notice = "Ruangan {$num} berhasil dihapus.";
        }
    }
}

$buildings = demo_buildings();
$rooms = demo_rooms();
$editRoom = !empty($_GET['edit_room']) ? room_by_number(trim($_GET['edit_room'])) : null;

$pageTitle = 'Kelola gedung & ruangan';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/admin-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">LOCATION MANAGEMENT</p>
        <h1>Kelola gedung, lantai &amp; ruangan</h1>
        <p class="muted">Perubahan tersimpan permanen untuk halaman Mahasiswa (Gedung, Lantai, Ruangan, 2D &amp; 3D).</p>
      </div>
    </div>

    <?php if ($notice): ?><div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger" style="margin-bottom:18px"><?= e($error) ?></div><?php endif; ?>

    <div class="panel" style="margin-bottom:18px">
      <h2>Tambah / perbarui gedung &amp; jumlah lantai</h2>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_building">
        <input name="code" placeholder="Kode, misal E" required>
        <input name="name" placeholder="Nama gedung" required>
        <input name="type" placeholder="Jenis (Akademik/Lab)" value="Akademik" required>
        <input type="number" name="floors" min="1" max="10" value="2" required>
        <input name="description" placeholder="Deskripsi singkat">
        <button class="btn btn-light" type="submit">Simpan gedung</button>
      </form>
    </div>

    <div class="panel" style="margin-bottom:18px">
      <div class="panel-head">
        <h2><?= $editRoom ? 'Edit ruangan: ' . e($editRoom['number']) : 'Tambah ruangan baru' ?></h2>
        <?php if ($editRoom): ?><a class="text-link" href="<?= e(url('/admin/locations.php')) ?>">Batal edit</a><?php endif; ?>
      </div>
      <form method="post" class="crud-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editRoom ? 'edit_room' : 'add_room' ?>">
        <?php if ($editRoom): ?><input type="hidden" name="orig_number" value="<?= e($editRoom['number']) ?>"><?php endif; ?>
        <input name="number" placeholder="Nomor, misal R-207" required value="<?= e($editRoom['number'] ?? '') ?>">
        <input name="name" placeholder="Nama ruangan" required value="<?= e($editRoom['name'] ?? '') ?>">
        <select name="building">
          <?php foreach ($buildings as $b): ?>
            <option value="<?= e($b['code']) ?>" <?= ($editRoom['building'] ?? 'B') === $b['code'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="floor">
          <?php foreach ([1, 2, 3, 4] as $n): ?>
            <option value="<?= $n ?>" <?= (int)($editRoom['floor'] ?? 1) === $n ? 'selected' : '' ?>>Lantai <?= $n ?></option>
          <?php endforeach; ?>
        </select>
        <input name="type" placeholder="Jenis ruangan" value="<?= e($editRoom['type'] ?? 'Ruang Kelas') ?>" required>
        <input type="number" name="capacity" value="<?= (int)($editRoom['capacity'] ?? 30) ?>" min="1" required>
        <button class="btn btn-primary" type="submit"><?= $editRoom ? 'Update ruangan' : 'Simpan ruangan' ?></button>
      </form>
    </div>

    <div class="panel">
      <div class="panel-head">
        <h2>Daftar ruangan (<?= count($rooms) ?>)</h2>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Nomor</th><th>Nama</th><th>Gedung</th><th>Lantai</th><th>Jenis</th><th>Kapasitas</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($rooms as $r): ?>
              <tr>
                <td><span class="desk-tag"><?= e($r['number']) ?></span></td>
                <td><b><?= e($r['name']) ?></b></td>
                <td><?= e($r['building_name']) ?></td>
                <td>Lantai <?= (int)$r['floor'] ?></td>
                <td><?= e($r['type']) ?></td>
                <td><?= (int)$r['capacity'] ?></td>
                <td style="display:flex;gap:8px;align-items:center">
                  <a class="icon-btn" href="<?= e(url('/admin/locations.php?edit_room=' . urlencode($r['number']))) ?>">Edit</a>
                  <form method="post" style="margin:0" onsubmit="return confirm('Hapus ruangan ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_room">
                    <input type="hidden" name="number" value="<?= e($r['number']) ?>">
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
