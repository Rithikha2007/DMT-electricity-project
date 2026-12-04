<?php
require_once 'includes/functions.php';
$err = ''; $v = ['name'=>'','consumer_id'=>'','address'=>'','mobile'=>'','meter_number'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pw = $_POST['password'] ?? '';
    if (in_array('', $v, true) || $pw === '') $err = 'Please fill in every field.';
    elseif (!preg_match('/^[A-Za-z0-9_-]{3,20}$/', $v['consumer_id'])) $err = 'Consumer ID can use letters, numbers, - and _ (3–20 characters).';
    elseif (!preg_match('/^[0-9]{10}$/', $v['mobile'])) $err = 'Mobile number must be exactly 10 digits.';
    elseif (strlen($pw) < 6) $err = 'Password must be at least 6 characters.';
    else {
        $st = db()->prepare('SELECT 1 FROM consumers WHERE consumer_id = ?'); $st->execute([$v['consumer_id']]);
        if ($st->fetch()) $err = 'This Consumer ID is already registered.';
        else {
            db()->prepare('INSERT INTO consumers (consumer_id,name,address,mobile,meter_number,password_hash) VALUES (?,?,?,?,?,?)')
                ->execute([$v['consumer_id'],$v['name'],$v['address'],$v['mobile'],$v['meter_number'],password_hash($pw, PASSWORD_DEFAULT)]);
            redirect('index.php?registered=1');
        }
    }
}
$title = 'Register';
include 'includes/auth_top.php';
?>
  <h1>Create your account</h1><p class="muted">Register once, then use your Consumer ID to log in.</p>
  <?php if ($err): ?><p class="note bad" role="alert"><?= e($err) ?></p><?php endif; ?>
  <form method="post" class="grid2"><?= csrf_field() ?>
    <label for="n">Full name<input id="n" name="name" value="<?= e($v['name']) ?>" required></label>
    <label for="c">Consumer ID<input id="c" name="consumer_id" value="<?= e($v['consumer_id']) ?>" pattern="[A-Za-z0-9_\-]{3,20}" required></label>
    <label class="full" for="a">Address<input id="a" name="address" value="<?= e($v['address']) ?>" required></label>
    <label for="m">Mobile number<input id="m" name="mobile" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" value="<?= e($v['mobile']) ?>" required></label>
    <label for="mt">Meter number<input id="mt" name="meter_number" value="<?= e($v['meter_number']) ?>" required></label>
    <label class="full" for="pw">Password (at least 6 characters)
      <span class="pw"><input id="pw" type="password" name="password" minlength="6" autocomplete="new-password" required><button type="button" data-toggle-pw="pw">Show</button></span></label>
    <button class="btn block full">Register</button>
  </form>
  <p class="muted center">Already registered? <a href="index.php">Log in</a></p>
<?php include 'includes/auth_bottom.php'; ?>
