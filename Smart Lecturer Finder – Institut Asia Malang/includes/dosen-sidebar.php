<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$dosenLinks = [
    ['dashboard.php', '◈', 'Dashboard & Profil'],
    ['status.php', '◉', 'Status & Kehadiran'],
    ['schedule.php', '◷', 'Jadwal Mengajar'],
];
?>
<p class="sidebar-label">PORTAL DOSEN</p>
<?php foreach ($dosenLinks as [$file, $icon, $label]): ?>
  <a class="<?= $currentPage === $file ? 'active' : '' ?>" href="<?= e(url('/dosen/' . $file)) ?>"><?= $icon ?> <?= e($label) ?></a>
<?php endforeach; ?>
<p class="sidebar-label">AKUN</p>
<a href="<?= e(url('/logout.php')) ?>">↪ Keluar</a>
