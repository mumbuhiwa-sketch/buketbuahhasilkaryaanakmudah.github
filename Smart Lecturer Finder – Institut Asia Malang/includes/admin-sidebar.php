<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$adminLinks = [
    ['dashboard.php', '◈', 'Ringkasan'],
    ['lecturers.php', '▤', 'Data Dosen'],
    ['locations.php', '⌖', 'Gedung, Lantai & Ruang'],
    ['schedules.php', '◷', 'Jadwal & Status'],
    ['logs.php', '↺', 'Aktivitas & QR Code'],
];
?>
<p class="sidebar-label">ADMIN CONSOLE</p>
<?php foreach ($adminLinks as [$file, $icon, $label]): ?>
  <a class="<?= $currentPage === $file ? 'active' : '' ?>" href="<?= e(url('/admin/' . $file)) ?>"><?= $icon ?> <?= e($label) ?></a>
<?php endforeach; ?>
<p class="sidebar-label">AKUN</p>
<a href="<?= e(url('/logout.php')) ?>">↪ Keluar</a>
