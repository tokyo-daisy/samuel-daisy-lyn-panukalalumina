
<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/_helpers.php';

requireMethod(['POST']);

$data = json_in();
inputRequired($data, ['username', 'password']);

$pdo = db();

$stmt = $pdo->prepare(
    'SELECT id, full_name, username, password_hash, role, organization_id
     FROM users WHERE username = ?'
);
$stmt->execute([trim($data['username'])]);
$user = $stmt->fetch();

if (!$user || !password_verify($data['password'], $user['password_hash'])) {
    json_out(['error' => 'Invalid username or password'], 401);
}

unset($user['password_hash']);

json_out([
    'message' => 'Login successful',
    'token' => (string)$user['id'],
    'user' => $user
]);
