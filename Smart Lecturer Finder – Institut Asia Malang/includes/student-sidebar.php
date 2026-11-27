<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$studentLinks = [
    ['dashboard.php', '▦', 'Dashboard'],
    ['search.php', '⌕', 'Cari Dosen'],
    ['campus-map.php', '⌖', 'Peta Kampus'],
    ['location.php', '◉', 'Lokasi Saya'],
    ['buildings.php', '▤', 'Daftar Gedung'],
    ['floors.php', '▥', 'Daftar Lantai'],
    ['rooms.php', '▦', 'Daftar Ruangan'],
    ['map.php', '▧', 'Denah 2D'],
    ['3d.php', '◇', 'Denah 3D'],
    ['schedule.php', '◷', 'Jadwal Dosen'],
    ['history.php', '↺', 'Riwayat Pencarian'],
    ['profile.php', '◎', 'Profil Saya'],
    ['help.php', '?', 'Bantuan'],
];
?>
<p class="sidebar-label">MENU MAHASISWA</p>
<?php foreach ($studentLinks as [$file, $icon, $label]):
  $isActive = ($currentPage === $file)
    || ($currentPage === 'search-enhanced.php' && $file === 'search.php')
    || ($currentPage === 'lecturer-detail.php' && $file === 'search.php');
?>
  <a class="<?= $isActive ? 'active' : '' ?>" href="<?= e(url('/mahasiswa/' . $file)) ?>"><?= $icon ?> <?= e($label) ?></a>
<?php endforeach; ?>
<p class="sidebar-label">AKUN</p>
<a href="<?= e(url('/logout.php')) ?>">↪ Logout</a>
