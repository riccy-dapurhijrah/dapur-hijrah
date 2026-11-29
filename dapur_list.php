<?php
// Mengembalikan potongan HTML daftar pesanan aktif (dipanggil berkala oleh dapur.php)
require __DIR__ . '/config.php';
require_role(['dapur']);

$pdo = db();
$rows = $pdo->query("SELECT p.id, p.pelanggan, p.meja, p.status, p.dibuat_pada,
                            d.jumlah, d.catatan, m.nama AS menu
                     FROM pesanan p
                     JOIN detail_pesanan d ON d.pesanan_id = p.id
                     JOIN menu m ON m.id = d.menu_id
                     WHERE p.status IN ('Baru','Diproses')
                     ORDER BY p.id ASC, d.id ASC")->fetchAll();

$orders = [];
foreach ($rows as $r) {
    $orders[$r['id']]['info'] = $r;
    $orders[$r['id']]['items'][] = $r;
}

if (!$orders) { echo '<p class="muted">Belum ada pesanan masuk.</p>'; exit; }

foreach ($orders as $id => $o):
    $i = $o['info'];
    $menit = max(0, (int)floor((time() - strtotime($i['dibuat_pada'])) / 60));
    $next = $i['status'] === 'Baru' ? 'Diproses' : 'Selesai';
?>
<div class="order <?= e($i['status']) ?>">
  <div class="head">
    <b>#<?= (int)$id ?> - <?= e($i['pelanggan']) ?><?= $i['meja'] ? ' (Meja ' . e($i['meja']) . ')' : '' ?></b>
    <span class="badge <?= e($i['status']) ?>"><?= e($i['status']) ?></span>
  </div>
  <div class="muted"><?= e(date('H:i', strtotime($i['dibuat_pada']))) ?> - <?= $menit ?> menit lalu</div>
  <ul>
    <?php foreach ($o['items'] as $it): ?>
      <li><b><?= (int)$it['jumlah'] ?>x</b> <?= e($it['menu']) ?><?= $it['catatan'] ? ' <i>(' . e($it['catatan']) . ')</i>' : '' ?></li>
    <?php endforeach; ?>
  </ul>
  <button class="btn" data-id="<?= (int)$id ?>" data-status="<?= e($next) ?>">
    <?= $next === 'Diproses' ? 'Mulai proses' : 'Tandai selesai' ?>
  </button>
</div>
<?php endforeach;
