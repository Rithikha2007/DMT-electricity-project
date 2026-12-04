<?php
require_once 'includes/functions.php';
if (!empty($_SESSION['consumer_id'])) redirect('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM consumers WHERE consumer_id = ?');
    $st->execute([trim($_POST['consumer_id'] ?? '')]);
    $c = $st->fetch();
    if ($c && password_verify($_POST['password'] ?? '', $c['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['consumer_id'] = $c['consumer_id'];
        redirect('dashboard.php');
    }
    $err = 'Consumer ID or password is incorrect.';
}
$title = 'Log in';
include 'includes/auth_top.php';
?>
  <h1>Welcome back</h1><p class="muted">Log in with your Consumer ID.</p>
  <?php if (!empty($_GET['registered'])): ?><p class="note good">Registration successful. You can log in now.</p><?php endif; ?>
  <?php if ($err): ?><p class="note bad" role="alert"><?= e($err) ?></p><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <label for="cid">Consumer ID<input id="cid" name="consumer_id" autocomplete="username" required autofocus></label>
    <label for="pw">Password
      <span class="pw"><input id="pw" type="password" name="password" autocomplete="current-password" required><button type="button" data-toggle-pw="pw">Show</button></span></label>
    <button class="btn block">Log in</button>
  </form>
  <p class="muted center">New consumer? <a href="register.php">Create an account</a></p>
<?php include 'includes/auth_bottom.php'; ?>
