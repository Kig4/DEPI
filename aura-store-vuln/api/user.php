<?php require_once __DIR__ . '/../config.php';
// VULN (IDOR + excessive data exposure): returns any user's profile (incl. password hash) by id.
// Only checks that *some* user is logged in, never that it is the same user or an admin.
header('Content-Type: application/json');
if (!user()) { http_response_code(401); echo json_encode(['error' => 'login required']); exit; }
$st = $pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$_GET['id'] ?? 0]);        //vuln
$u = $st->fetch();
if (!$u) { http_response_code(404); echo json_encode(['error' => 'not found']); exit; }
echo json_encode($u);
