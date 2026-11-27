<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$pageTitle = 'Daftar gedung';
$buildings = demo_buildings();
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="breadcrumb"><a href="<?= e(url('/mahasiswa/dashboard.php')) ?>">Dashboard</a> / <span>Daftar Gedung</span></div>
    <div class="page-heading">
      <div>
        <p class="eyebrow">CAMPUS DIRECTORY</p>
        <h1>Daftar gedung</h1>
        <p class="muted">Pilih gedung untuk melihat daftar lantai, ruangan, atau model bangunan 3D.</p>
      </div>
    </div>
    <div class="entity-grid">
      <?php foreach ($buildings as $b): ?>
        <article class="panel entity-card">
          <div class="entity-visual"><?= e($b['code']) ?></div>
          <p class="eyebrow"><?= e($b['type']) ?></p>
          <h2><?= e($b['name']) ?></h2>
          <p class="muted"><?= e($b['description']) ?></p>
          <div class="entity-meta">
            <span><?= (int)$b['floors'] ?> lantai</span>
            <span><?= (int)$b['rooms'] ?> ruangan</span>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <a class="btn btn-light btn-sm" href="<?= e(url('/mahasiswa/floors.php?building=' . urlencode($b['code']))) ?>">Pilih lantai →</a>
            <a class="text-link" href="<?= e(url('/mahasiswa/3d.php?building=' . urlencode($b['code']))) ?>">Model 3D</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
