<?php
// ===== Pengaturan database (default XAMPP) =====
const DB_HOST = 'localhost';
const DB_NAME = 'dapur_hijrah';
const DB_USER = 'root';
const DB_PASS = '';

date_default_timezone_set('Asia/Jakarta');
session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

// Escape output supaya aman dari XSS
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function rupiah($n): string { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

// Token CSRF sederhana untuk setiap form POST
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $t)) { http_response_code(400); exit('Token tidak valid. Muat ulang halaman.'); }
}

// Wajib login dan sesuai peran
function require_role(array $roles): array {
    if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }
    if (!in_array($_SESSION['user']['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak.'); }
    return $_SESSION['user'];
}

function home_for(string $role): string {
    return ['kasir' => 'kasir.php', 'dapur' => 'dapur.php', 'pemilik' => 'riwayat.php'][$role] ?? 'index.php';
}

function page_header(string $title, ?array $user = null): void { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - Dapur Hijrah</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top">
  <strong>Dapur Hijrah</strong>
  <?php if ($user): ?>
  <nav>
    <?php if (in_array($user['role'], ['kasir'], true)): ?><a href="kasir.php">Pesanan</a><?php endif; ?>
    <?php if (in_array($user['role'], ['dapur'], true)): ?><a href="dapur.php">Dapur</a><?php endif; ?>
    <?php if (in_array($user['role'], ['kasir', 'pemilik'], true)): ?><a href="riwayat.php">Riwayat</a><?php endif; ?>
    <span class="who"><?= e($user['nama']) ?> (<?= e($user['role']) ?>)</span>
    <a href="logout.php">Keluar</a>
  </nav>
  <?php endif; ?>
</header>
<main>
<?php }

function page_footer(): void { ?>
</main>
</body>
</html>
<?php }
