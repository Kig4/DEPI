<?php require_once 'config.php'; require_login();
// VULN (IDOR): the order is looked up by id only - ownership (user_id) is never checked,
// so any logged-in user can read any other customer's order, address and phone.
$id = $_GET['id'] ?? 0;
$st = $pdo->prepare('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?');    // vuln. 
$st->execute([$id]); $o = $st->fetch();
if (!$o) { http_response_code(404); $pageTitle = 'Not found'; require 'header.php'; echo '<p>Order not found.</p>'; require 'footer.php'; exit; }
$it = $pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $it->execute([$o['id']]);
$pageTitle = 'Order #' . $o['id']; require 'header.php'; ?>
<h1>Order #<?= $o['id'] ?></h1>
<div class="order">
  <div class="orderhead"><span><?= e($o['created_at']) ?></span> <span class="badge"><?= e($o['status']) ?></span> <b><?= money($o['total']) ?></b></div>
  <p><b>Customer:</b> <?= e($o['name']) ?> (<?= e($o['email']) ?>)<br>
     <b>Phone:</b> <?= e($o['phone']) ?><br>
     <b>Address:</b> <?= e($o['address']) ?></p>
  <ul><?php foreach ($it->fetchAll() as $i): ?><li><?= e($i['title']) ?> × <?= $i['quantity'] ?> — <?= money($i['price'] * $i['quantity']) ?></li><?php endforeach; ?></ul>
</div>
<?php require 'footer.php'; ?>
