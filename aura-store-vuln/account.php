<?php if (!defined('IN_ADMIN')) require_once __DIR__ . '/config.php';
if (!user()) { header('Location: ' . url(defined('IN_ADMIN') ? 'admin/login.php' : 'login.php')); exit; }
$id = user()['id']; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {
    // VULN (CSRF): no token check; parameters also accepted via GET
    $a = $_REQUEST['action'] ?? '';
    $st = $pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$id]); $me = $st->fetch();
    if ($a === 'image') {
        // VULN (unrestricted file upload): no MIME/extension/content validation, original filename kept, stored in web-accessible uploads/
        $f = $_FILES['avatar'] ?? null;
        if (!$f || $f['error'] !== 0) $err = 'Upload failed.';
        else {
            $name = $f['name'];
            move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $name);
            $pdo->prepare('UPDATE users SET avatar=? WHERE id=?')->execute([$name, $id]); flash('Photo updated.');
        }
    } elseif ($a === 'email') {
        $em = trim($_REQUEST['email'] ?? '');
        if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $err = 'Invalid email.';
        else {
            $c = $pdo->prepare('SELECT id FROM users WHERE email=? AND id<>?'); $c->execute([$em, $id]);
            if ($c->fetch()) $err = 'That email is already used.';
            else { $pdo->prepare('UPDATE users SET email=? WHERE id=?')->execute([$em, $id]); $_SESSION['user']['email'] = $em; flash('Email updated.'); }
        }
    } elseif ($a === 'password') {
        $p1 = $_REQUEST['password'] ?? '';
        if (strlen($p1) < 6) $err = 'New password must be at least 6 characters.';
        else { $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($p1, PASSWORD_DEFAULT), $id]); flash('Password changed.'); }
    } elseif ($a === 'phone') {
        $ph = trim($_REQUEST['phone'] ?? '');
        if (!preg_match('/^\+?[0-9 \-]{7,20}$/', $ph)) $err = 'Enter a valid phone number.';
        else { $pdo->prepare('UPDATE users SET phone=? WHERE id=?')->execute([$ph, $id]); flash('Phone saved.'); }
    }
    if (!$err) { header('Location: account.php'); exit; }
}
$st = $pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$id]); $me = $st->fetch();
$pageTitle = 'Account settings'; require __DIR__ . '/header.php';
if (defined('IN_ADMIN')) require __DIR__ . '/admin/_nav.php'; ?>
<div class="form">
  <h1>Account settings</h1>
  <?php if ($err): ?><div class="error"><?= e($err) ?></div><?php endif; ?>
  <img src="<?= url('uploads/' . e($me['avatar'] ?: '.gitkeep')) ?>" alt="" style="width:96px;height:96px;border-radius:50%;object-fit:cover;background:#ddd">
  <form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="image">
    <label>Change image <input type="file" name="avatar" accept="image/*" required></label><button class="btn">Upload</button></form><hr>
  <form method="post"><input type="hidden" name="action" value="email">
    <label>New email <input type="email" name="email" value="<?= e($me['email']) ?>" required></label>
    <button class="btn">Change email</button></form><hr>
  <form method="post"><input type="hidden" name="action" value="password">
    
    <label>New password <input type="password" name="password" minlength="6" required></label>
    <button class="btn">Reset password</button></form><hr>
  <form method="post"><input type="hidden" name="action" value="phone">
    <label>Phone number <input type="tel" name="phone" value="<?= e($me['phone']) ?>" required></label><button class="btn">Save phone</button></form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
