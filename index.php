<?php
require __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) { header('Location: ' . home_for($_SESSION['user']['role'])); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: ' . home_for($u['role'])); exit;
    }
    $error = 'Username atau password salah.';
}
page_header('Login');
?>
<div class="card narrow">
  <h2>Masuk</h2>
  <?php if ($error): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Username</label>
    <input name="username" required autofocus>
    <label>Password</label>
    <input name="password" type="password" required>
    <button class="btn" type="submit">Masuk</button>
  </form>
</div>
<?php page_footer();
