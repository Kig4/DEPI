<?php require_once 'config.php';
// VULN (OS command injection): user input is concatenated into a shell command.
// e.g. status.php?host=127.0.0.1;id   |   host=127.0.0.1 && whoami   |   host=127.0.0.1 | dir (Windows)
$out = null; $host = $_REQUEST['host'] ?? '';
if ($host !== '') {
    $cmd = (stripos(PHP_OS, 'WIN') === 0 ? 'ping -n 2 ' : 'ping -c 2 ') . $host;
    $out = shell_exec($cmd . ' 2>&1');
}
$pageTitle = 'Server status'; require 'header.php'; ?>
<form method="get" class="form">
  <h1>Server status</h1>
  <p class="note">Check that a delivery partner's server is reachable.</p>
  <label>Host or IP <input name="host" value="<?= e($host) ?>" placeholder="127.0.0.1"></label>
  <button class="btn">Ping</button>
</form>
<?php if ($out !== null): ?><pre style="background:#111;color:#0f0;padding:12px;overflow:auto"><?= e($out) ?></pre><?php endif; ?>
<?php require 'footer.php'; ?>
