<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $code = strtoupper(trim($_POST['student_code'] ?? ''));
        $prodi = trim($_POST['study_program'] ?? 'Teknik Informatika');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass = $_POST['password'] ?? '';

        $store = load_store();
        if ($name === '' || $code === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            $error = 'Lengkapi seluruh data dan gunakan password minimal 6 karakter.';
        } elseif (isset($store['users'][$email])) {
            $error = 'Email sudah terdaftar. Silakan langsung masuk.';
        } else {
            $store['users'][$email] = [
                'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
                'role' => 'student',
                'name' => $name,
                'student_code' => $code,
                'study_program' => $prodi !== '' ? $prodi : 'Teknik Informatika',
            ];
            save_store($store);
            $_SESSION['user'] = [
                'email' => $email,
                'role' => 'student',
                'name' => $name,
                'student_code' => $code,
                'study_program' => $prodi !== '' ? $prodi : 'Teknik Informatika',
            ];
            log_activity($email, 'student', 'Registrasi Mahasiswa', "Akun {$name} ({$code}) dibuat.");
            redirect_to('/mahasiswa/dashboard.php');
        }
    }
}

$pageTitle = 'Daftar Akun Mahasiswa';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
  <div class="auth-panel">
    <a href="<?= e(url('/login.php')) ?>" class="back-link">← Kembali ke halaman masuk</a>
    <div class="auth-heading">
      <p class="eyebrow">STUDENT REGISTRATION</p>
      <h1>Buat akun<br><em>mahasiswa.</em></h1>
      <p>Daftar untuk mencari lokasi dosen, denah 3D, dan menyimpan riwayat pencarian Anda.</p>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" class="form-stack">
      <?= csrf_field() ?>
      <label>Nama lengkap
        <input name="name" placeholder="Contoh: Raka Pratama" required value="<?= e($_POST['name'] ?? '') ?>">
      </label>
      <div class="two-fields">
        <label>NIM
          <input name="student_code" placeholder="23110099" required value="<?= e($_POST['student_code'] ?? '') ?>">
        </label>
        <label>Program Studi
          <input name="study_program" value="<?= e($_POST['study_program'] ?? 'Teknik Informatika') ?>" required>
        </label>
      </div>
      <label>Email kampus
        <input type="email" name="email" placeholder="nama@asia.ac.id" required value="<?= e($_POST['email'] ?? '') ?>">
      </label>
      <label>Password (min. 6 karakter)
        <input type="password" name="password" minlength="6" placeholder="••••••••" required>
      </label>
      <button class="btn btn-primary btn-full" type="submit">Buat akun &amp; masuk <span>↗</span></button>
    </form>
  </div>
  <div class="auth-art">
    <div class="art-orbit orbit-one"></div>
    <div class="art-orbit orbit-two"></div>
    <div class="art-card">
      <span class="art-kicker">SMART CAMPUS</span>
      <strong>3D</strong>
      <span>Gedung · Lantai · Ruang · Meja</span>
      <div class="art-line"></div>
      <small>Navigasi simulasi siap pakai</small>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
