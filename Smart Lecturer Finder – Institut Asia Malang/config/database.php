<?php
declare(strict_types=1);

/**
 * Koneksi PDO MySQL opsional untuk mode produksi.
 */
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $host = getenv('SLF_DB_HOST') ?: '127.0.0.1';
        $name = getenv('SLF_DB_NAME') ?: 'smart_lecturer_finder';
        $user = getenv('SLF_DB_USER') ?: 'root';
        $pass = getenv('SLF_DB_PASS') ?: '';
        $pdo = new PDO(
            "mysql:host={$host};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}
