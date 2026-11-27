<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir tidak valid, silakan muat ulang halaman.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass = $_POST['password'] ?? '';
        $user = demo_users()[$email] ?? null;

        $valid = false;
        if ($user) {
            if (!empty($user['password_hash']) && password_verify($pass, $user['password_hash'])) {
                $valid = true;
            } elseif (isset($user['password']) && hash_equals($user['password'], $pass)) {
                $valid = true;
            }
        }

        if ($valid) {
            $_SESSION['user'] = [
                'email' => $email,
                'role' => $user['role'],
                'name' => $user['name'],
                'student_code' => $user['student_code'] ?? '',
                'study_program' => $user['study_program'] ?? 'Teknik Informatika',
            ];
            log_activity($email, $user['role'], 'Login', 'Pengguna berhasil masuk ke sistem.');
            redirect_to(dashboard_path_for_role($user['role']));
        }
        $error = 'Email atau password belum sesuai.';
    }
}

$pageTitle = 'Masuk';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
  <div class="auth-panel">
    <a href="<?= e(url('/index.php')) ?>" class="back-link">← Kembali ke beranda</a>
    <div class="auth-heading">
      <p class="eyebrow">WELCOME BACK</p>
      <h1>Masuk ke<br><em>ruang kerja Anda.</em></h1>
      <p>Satu akun untuk menemukan, mengelola, dan memetakan lokasi dosen.</p>
    </div>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" class="form-stack">
      <?= csrf_field() ?>
      <label>Email atau username
        <input type="email" name="email" placeholder="nama@asia.ac.id" required>
      </label>
      <label>Password
        <div class="password-wrap">
          <input type="password" name="password" id="password" placeholder="••••••••" required>
          <button type="button" class="password-toggle" onclick="togglePassword()">Tampilkan</button>
        </div>
      </label>
      <button class="btn btn-primary btn-full" type="submit">Masuk ke dashboard <span>↗</span></button>
    </form>
    <p class="muted" style="margin-top:16px">Mahasiswa baru? <a class="text-link" href="<?= e(url('/register.php')) ?>">Daftar akun mahasiswa →</a></p>
    <div class="demo-accounts">
      <small>AKUN DEMO</small>
      <div>
        <button type="button" onclick="fillLogin('mahasiswa@asia.ac.id','mahasiswa123')"><b>Mahasiswa</b><span>mahasiswa@asia.ac.id</span></button>
        <button type="button" onclick="fillLogin('dosen@asia.ac.id','dosen123')"><b>Dosen</b><span>dosen@asia.ac.id</span></button>
        <button type="button" onclick="fillLogin('admin@asia.ac.id','admin123')"><b>Admin</b><span>admin@asia.ac.id</span></button>
      </div>
    </div>
  </div>
  <div class="auth-art">
    <div class="art-orbit orbit-one"></div>
    <div class="art-orbit orbit-two"></div>
    <div class="art-card">
      <span class="art-kicker">NEXT DESTINATION</span>
      <strong>C2</strong>
      <span>Gedung B · Lt. 2 · R-201</span>
      <div class="art-line"></div>
      <small>Rute siap digunakan</small>
    </div>
  </div>
</main>
<script>
function fillLogin(e, p) {
  document.querySelector('[name=email]').value = e;
  document.querySelector('[name=password]').value = p;
}
function togglePassword() {
  const p = document.getElementById('password');
  p.type = p.type === 'password' ? 'text' : 'password';
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
