<?php
require __DIR__ . '/config.php';
$user = require_role(['kasir']);

$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pelanggan = trim($_POST['pelanggan'] ?? '');
    $meja = trim($_POST['meja'] ?? '');
    $jumlah = $_POST['jumlah'] ?? [];
    $catatan = $_POST['catatan'] ?? [];

    // Kumpulkan item yang jumlahnya > 0
    $items = [];
    foreach ($jumlah as $menuId => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) $items[(int)$menuId] = min($qty, 99);
    }

    if ($pelanggan === '') {
        $err = 'Isi nama pelanggan.';
    } elseif (!$items) {
        $err = 'Pilih minimal satu menu (jumlah lebih dari 0).';
    } else {
        $pdo = db();
        // Pastikan semua menu masih tersedia
        $in = implode(',', array_fill(0, count($items), '?'));
        $st = $pdo->prepare("SELECT id FROM menu WHERE tersedia = 1 AND id IN ($in)");
        $st->execute(array_keys($items));
        $valid = array_column($st->fetchAll(), 'id');
        if (count($valid) !== count($items)) {
            $err = 'Ada menu yang sudah habis. Muat ulang halaman lalu pilih lagi.';
        } else {
            try {
                $pdo->beginTransaction();
                $pdo->prepare('INSERT INTO pesanan (pelanggan, meja, status, dibuat_oleh, dibuat_pada) VALUES (?,?,?,?,?)')
                    ->execute([mb_substr($pelanggan, 0, 60), mb_substr($meja, 0, 20) ?: null, 'Baru', $user['id'], date('Y-m-d H:i:s')]);
                $pid = (int)$pdo->lastInsertId();
                $ins = $pdo->prepare('INSERT INTO detail_pesanan (pesanan_id, menu_id, jumlah, catatan) VALUES (?,?,?,?)');
                foreach ($items as $menuId => $qty) {
                    $c = trim($catatan[$menuId] ?? '');
                    $ins->execute([$pid, $menuId, $qty, $c !== '' ? mb_substr($c, 0, 100) : null]);
                }
                $pdo->commit();
                $msg = "Pesanan #$pid terkirim ke dapur.";
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $err = 'Gagal menyimpan pesanan. Coba lagi.';
            }
        }
    }
}

$menu = db()->query("SELECT * FROM menu ORDER BY kategori, nama")->fetchAll();
$terakhir = db()->query("SELECT id, pelanggan, meja, status, dibuat_pada FROM pesanan ORDER BY id DESC LIMIT 8")->fetchAll();

page_header('Input Pesanan', $user);
?>
<h2>Input Pesanan</h2>
<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<form method="post" class="card">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="row">
    <div><label>Nama pelanggan</label><input name="pelanggan" required maxlength="60"></div>
    <div><label>No. meja (opsional)</label><input name="meja" maxlength="20"></div>
  </div>

  <h3>Pilih menu</h3>
  <?php $kat = ''; foreach ($menu as $m):
        if ($m['kategori'] !== $kat) { $kat = $m['kategori']; echo '<h4>' . e($kat) . '</h4>'; } ?>
    <div class="item <?= $m['tersedia'] ? '' : 'habis' ?>">
      <div class="info">
        <b><?= e($m['nama']) ?></b>
        <span class="muted"><?= rupiah($m['harga']) ?><?= $m['tersedia'] ? '' : ' - HABIS' ?></span>
      </div>
      <?php if ($m['tersedia']): ?>
        <input class="qty" type="number" name="jumlah[<?= (int)$m['id'] ?>]" min="0" max="99" value="0" inputmode="numeric">
        <input class="note" type="text" name="catatan[<?= (int)$m['id'] ?>]" maxlength="100" placeholder="Catatan (mis. tanpa pedas)">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <button class="btn" type="submit">Kirim ke Dapur</button>
</form>

<h3>Pesanan terakhir</h3>
<table>
  <tr><th>#</th><th>Pelanggan</th><th>Meja</th><th>Status</th><th>Waktu</th></tr>
  <?php foreach ($terakhir as $p): ?>
  <tr>
    <td><?= (int)$p['id'] ?></td><td><?= e($p['pelanggan']) ?></td><td><?= e($p['meja']) ?></td>
    <td><span class="badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
    <td><?= e(date('H:i', strtotime($p['dibuat_pada']))) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php page_footer();
