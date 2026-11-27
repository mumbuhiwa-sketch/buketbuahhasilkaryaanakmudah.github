<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Hitung base path relatif terhadap DOCUMENT_ROOT agar link bekerja
 * baik di root server (`php -S`) maupun subfolder (`localhost/smart-lecturer-finder`).
 */
function base_path(): string {
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    if ($docRoot !== '' && $projectRoot !== '' && str_starts_with(strtolower($projectRoot), strtolower($docRoot))) {
        $rel = rtrim(substr($projectRoot, strlen($docRoot)), '/');
        $cached = $rel;
        return $cached;
    }
    $cached = '';
    return $cached;
}

/**
 * Hasilkan URL lengkap dengan base_path.
 */
function url(string $path = '/'): string {
    $normalized = '/' . ltrim($path, '/');
    return base_path() . $normalized;
}

/**
 * Redirect aman ke path internal aplikasi.
 */
function redirect_to(string $path): never {
    header('Location: ' . url($path));
    exit;
}

/**
 * Pastikan pengguna login dan (opsional) memiliki role tertentu.
 */
function require_login(?string $role = null): void {
    if (empty($_SESSION['user'])) {
        redirect_to('/login.php');
    }
    if ($role !== null && ($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        $home = dashboard_path_for_role((string)($_SESSION['user']['role'] ?? ''));
        echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Akses Ditolak</title><link rel="stylesheet" href="' . htmlspecialchars(url('/assets/css/style.css')) . '"></head><body style="display:grid;place-items:center;min-height:100vh;padding:24px"><div class="panel" style="max-width:460px;text-align:center"><p class="eyebrow">403 · FORBIDDEN</p><h1>Akses ditolak</h1><p class="muted">Halaman ini khusus untuk peran ' . htmlspecialchars(role_label($role)) . '.</p><div style="margin-top:20px;display:flex;gap:10px;justify-content:center"><a class="btn btn-primary" href="' . htmlspecialchars(url($home)) . '">Ke Dashboard Anda</a><a class="btn btn-light" href="' . htmlspecialchars(url('/logout.php')) . '">Keluar</a></div></div></body></html>';
        exit;
    }
}

function dashboard_path_for_role(string $role): string {
    return match ($role) {
        'student' => '/mahasiswa/dashboard.php',
        'lecturer' => '/dosen/dashboard.php',
        'admin' => '/admin/dashboard.php',
        default => '/index.php',
    };
}

function role_label(string $role): string {
    return [
        'student' => 'Mahasiswa',
        'lecturer' => 'Dosen',
        'admin' => 'Admin',
    ][$role] ?? 'Pengguna';
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && $token !== '' && hash_equals(csrf_token(), $token);
}

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
