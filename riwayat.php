<?php
require __DIR__ . '/config.php';
$user = require_role(['kasir', 'pemilik']);

$tgl = $_GET['tgl'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) $tgl = date('Y-m-d');

$st = db()->prepare("SELECT p.*, u.nama AS kasir,
        GROUP_CONCAT(CONCAT(d.jumlah, 'x ', m.nama) SEPARATOR ', ') AS isi
    FROM pesanan p
    JOIN users u ON u.id = p.dibuat_oleh
    JOIN detail_pesanan d ON d.pesanan_id = p.id
    JOIN menu m ON m.id = d.menu_id
    WHERE DATE(p.dibuat_pada) = ?
    GROUP BY p.id
    ORDER BY p.id DESC");
$st->execute([$tgl]);
$rows = $st->fetchAll();

function selisih_menit($a, $b): string {
    if (!$a || !$b) return '-';
    return round((strtotime($b) - strtotime($a)) / 60, 1) . ' mnt';
}

page_header('Riwayat Pesanan', $user);
?>
<h2>Riwayat Pesanan</h2>
<form method="get" class="inline">
  <input type="date" name="tgl" value="<?= e($tgl) ?>">
  <button class="btn" type="submit">Tampilkan</button>
</form>
<p class="muted">Jumlah pesanan: <b><?= count($rows) ?></b></p>
<div class="scroll">
<table>
  <tr><th>#</th><th>Pelanggan</th><th>Meja</th><th>Pesanan</th><th>Status</th><th>Masuk</th><th>Waktu ke selesai</th></tr>
  <?php foreach ($rows as $p): ?>
  <tr>
    <td><?= (int)$p['id'] ?></td>
    <td><?= e($p['pelanggan']) ?></td>
    <td><?= e($p['meja']) ?></td>
    <td><?= e($p['isi']) ?></td>
    <td><span class="badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
    <td><?= e(date('H:i', strtotime($p['dibuat_pada']))) ?></td>
    <td><?= e(selisih_menit($p['dibuat_pada'], $p['selesai_pada'])) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php page_footer();
