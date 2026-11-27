<?php
require __DIR__ . '/../includes/auth.php';
require_login('student');
require __DIR__ . '/../includes/data.php';

$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $name = trim($_POST['name'] ?? '');
    $code = strtoupper(trim($_POST['student_code'] ?? ''));
    $prodi = trim($_POST['study_program'] ?? '');
    if ($name !== '') {
        $email = $_SESSION['user']['email'];
        $store = load_store();
        if (isset($store['users'][$email])) {
            $store['users'][$email]['name'] = $name;
            $store['users'][$email]['student_code'] = $code;
            $store['users'][$email]['study_program'] = $prodi;
            save_store($store);
        }
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['student_code'] = $code;
        $_SESSION['user']['study_program'] = $prodi;
        $notice = 'Profil mahasiswa berhasil diperbarui.';
    }
}

$u = $_SESSION['user'];
$pageTitle = 'Profil saya';
require __DIR__ . '/../includes/header.php';
?>
<main class="app-shell">
  <aside class="sidebar"><?php require __DIR__ . '/../includes/student-sidebar.php'; ?></aside>
  <section class="app-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow">MY PROFILE</p>
        <h1>Profil saya</h1>
        <p class="muted">Informasi akun mahasiswa yang sedang masuk.</p>
      </div>
    </div>

    <?php if ($notice): ?>
      <div class="alert alert-info" style="margin-bottom:18px"><?= e($notice) ?></div>
    <?php endif; ?>

    <div class="profile-dashboard">
      <div class="panel profile-card">
        <div class="detail-avatar avatar"><?= e(strtoupper(substr($u['name'], 0, 1))) ?></div>
        <h2><?= e($u['name']) ?></h2>
        <p class="muted">Mahasiswa · <?= e($u['study_program'] ?? 'Teknik Informatika') ?></p>
        <div class="profile-desk">
          <small>NIM</small>
          <strong style="font-size:22px"><?= e(($u['student_code'] ?? '') ?: '23110042') ?></strong>
          <span><?= e($u['email']) ?></span>
        </div>
      </div>

      <div class="panel">
        <p class="eyebrow">PENGATURAN AKUN</p>
        <h2>Perbarui profil</h2>
        <form method="post" class="form-stack">
          <?= csrf_field() ?>
          <label>Nama lengkap
            <input name="name" value="<?= e($u['name']) ?>" required>
          </label>
          <label>NIM
            <input name="student_code" value="<?= e(($u['student_code'] ?? '') ?: '23110042') ?>" required>
          </label>
          <label>Program Studi
            <input name="study_program" value="<?= e($u['study_program'] ?? 'Teknik Informatika') ?>" required>
          </label>
          <button class="btn btn-primary" type="submit">Simpan perubahan</button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
