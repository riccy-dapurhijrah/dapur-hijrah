<?php
require __DIR__ . '/config.php';
require_role(['dapur']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$new = $_POST['status'] ?? '';
$now = date('Y-m-d H:i:s');

// Hanya boleh maju: Baru -> Diproses -> Selesai
if ($new === 'Diproses') {
    $st = db()->prepare("UPDATE pesanan SET status='Diproses', diproses_pada=? WHERE id=? AND status='Baru'");
} elseif ($new === 'Selesai') {
    $st = db()->prepare("UPDATE pesanan SET status='Selesai', selesai_pada=? WHERE id=? AND status='Diproses'");
} else { http_response_code(400); exit('Status tidak valid'); }

$st->execute([$now, $id]);
echo 'ok';
