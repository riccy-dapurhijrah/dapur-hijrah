<?php
require __DIR__ . '/config.php';
$user = require_role(['dapur']);
page_header('Dapur', $user);
?>
<h2>Pesanan Masuk</h2>
<p class="muted">Halaman ini memperbarui diri otomatis setiap 7 detik.</p>
<div id="daftar">Memuat...</div>

<script>
const CSRF = <?= json_encode(csrf_token()) ?>;
async function muat() {
  try {
    const r = await fetch('dapur_list.php', {cache: 'no-store'});
    if (r.status === 401 || r.redirected) { location.href = 'index.php'; return; }
    document.getElementById('daftar').innerHTML = await r.text();
  } catch (e) {
    document.getElementById('daftar').innerHTML = '<p class="err">Koneksi terputus, mencoba lagi...</p>';
  }
}
document.addEventListener('click', async (ev) => {
  const b = ev.target.closest('button[data-id]');
  if (!b) return;
  b.disabled = true;
  const fd = new FormData();
  fd.append('csrf', CSRF);
  fd.append('id', b.dataset.id);
  fd.append('status', b.dataset.status);
  await fetch('dapur_status.php', {method: 'POST', body: fd});
  muat();
});
muat();
setInterval(muat, 7000);
</script>
<?php page_footer();
