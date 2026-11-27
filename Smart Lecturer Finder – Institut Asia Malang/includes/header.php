<?php
$pageTitle = $pageTitle ?? 'Smart Lecturer Finder';
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? '';
$basePath = function_exists('base_path') ? base_path() : '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> · Smart Lecturer Finder</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('/assets/css/style.css')) ?>">
<script>window.APP_BASE = <?= json_encode($basePath) ?>;</script>
</head>
<body>
<div class="noise"></div>
<header class="topbar">
  <a class="brand" href="<?= e(url('/index.php')) ?>">
    <span class="brand-mark">SLF</span>
    <span><b>SMART</b> LECTURER FINDER<small>INSTITUT ASIA · MALANG</small></span>
  </a>
  <nav id="mainNav">
    <a href="<?= e(url('/index.php')) ?>">Beranda</a>
    <a href="<?= e(url('/about.php')) ?>">Tentang &amp; Bantuan</a>
    <?php if ($user): ?>
      <?php if ($role === 'student'): ?>
        <a href="<?= e(url('/mahasiswa/dashboard.php')) ?>">Dashboard</a>
        <a href="<?= e(url('/mahasiswa/search.php')) ?>">Cari Dosen</a>
        <a href="<?= e(url('/mahasiswa/campus-map.php')) ?>">Peta Kampus</a>
      <?php elseif ($role === 'lecturer'): ?>
        <a href="<?= e(url('/dosen/dashboard.php')) ?>">Portal Dosen</a>
        <a href="<?= e(url('/dosen/status.php')) ?>">Status</a>
        <a href="<?= e(url('/dosen/schedule.php')) ?>">Jadwal</a>
      <?php elseif ($role === 'admin'): ?>
        <a href="<?= e(url('/admin/dashboard.php')) ?>">Admin</a>
        <a href="<?= e(url('/admin/lecturers.php')) ?>">Dosen</a>
        <a href="<?= e(url('/admin/locations.php')) ?>">Lokasi</a>
      <?php endif; ?>
      <span class="user-pill"><?= e($user['name']) ?> · <?= e(role_label($role)) ?></span>
      <a class="btn btn-ghost" href="<?= e(url('/logout.php')) ?>">Keluar</a>
    <?php else: ?>
      <a href="<?= e(url('/register.php')) ?>">Daftar</a>
      <a class="btn btn-primary" href="<?= e(url('/login.php')) ?>">Masuk ke aplikasi <span>↗</span></a>
    <?php endif; ?>
  </nav>
  <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu" aria-expanded="false">☰</button>
</header>
