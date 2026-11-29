<?php
// Buka SEKALI di browser: http://localhost/dapur_hijrah/install.php
// Setelah selesai, hapus file ini.
require __DIR__ . '/config.php';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(60) NOT NULL,
        username VARCHAR(30) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('kasir','dapur','pemilik') NOT NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS menu (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(80) NOT NULL,
        kategori VARCHAR(30) NOT NULL DEFAULT 'Makanan',
        harga INT NOT NULL DEFAULT 0,
        tersedia TINYINT(1) NOT NULL DEFAULT 1
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS pesanan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pelanggan VARCHAR(60) NOT NULL,
        meja VARCHAR(20) NULL,
        status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
        dibuat_oleh INT NOT NULL,
        dibuat_pada DATETIME NOT NULL,
        diproses_pada DATETIME NULL,
        selesai_pada DATETIME NULL,
        FOREIGN KEY (dibuat_oleh) REFERENCES users(id)
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS detail_pesanan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pesanan_id INT NOT NULL,
        menu_id INT NOT NULL,
        jumlah INT NOT NULL,
        catatan VARCHAR(100) NULL,
        FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
        FOREIGN KEY (menu_id) REFERENCES menu(id)
    ) ENGINE=InnoDB");

    // Akun contoh (GANTI password setelah selesai uji coba)
    if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $st = $pdo->prepare('INSERT INTO users (nama, username, password_hash, role) VALUES (?,?,?,?)');
        $st->execute(['Kasir',   'kasir',   password_hash('kasir123',   PASSWORD_DEFAULT), 'kasir']);
        $st->execute(['Dapur',   'dapur',   password_hash('dapur123',   PASSWORD_DEFAULT), 'dapur']);
        $st->execute(['Pemilik', 'pemilik', password_hash('pemilik123', PASSWORD_DEFAULT), 'pemilik']);
    }

    // Menu contoh (UBAH sesuai menu dan harga asli cafe)
    if ((int)$pdo->query('SELECT COUNT(*) FROM menu')->fetchColumn() === 0) {
        $st = $pdo->prepare('INSERT INTO menu (nama, kategori, harga, tersedia) VALUES (?,?,?,1)');
        foreach ([
            ['Nasi Soto Daging', 'Makanan', 25000],
            ['Nasi Sop Daging', 'Makanan', 25000],
            ['Nasi Ayam Penyet', 'Makanan', 22000],
            ['Nasi Ayam Bakar', 'Makanan', 22000],
            ['Nasi Biryani Ayam', 'Makanan', 30000],
            ['Kentang Goreng', 'Camilan', 15000],
            ['Sunkist Susu', 'Minuman', 18000],
            ['Teh Hijau Susu', 'Minuman', 18000],
        ] as $m) $st->execute($m);
    }
    $ok = true;
} catch (Throwable $ex) {
    $ok = false; $err = $ex->getMessage();
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install</title><link rel="stylesheet" href="style.css"></head><body><main>
<?php if ($ok): ?>
  <div class="card"><h2>Instalasi berhasil</h2>
  <p>Database <b><?= e(DB_NAME) ?></b> dan data contoh sudah dibuat.</p>
  <p>Akun contoh: <b>kasir / kasir123</b>, <b>dapur / dapur123</b>, <b>pemilik / pemilik123</b>.</p>
  <p><a class="btn" href="index.php">Ke halaman login</a></p>
  <p class="muted">Penting: hapus file install.php setelah ini.</p></div>
<?php else: ?>
  <div class="card"><h2>Instalasi gagal</h2><p><?= e($err) ?></p>
  <p>Pastikan Apache dan MySQL di XAMPP sudah menyala, dan isi config.php sudah benar.</p></div>
<?php endif; ?>
</main></body></html>
