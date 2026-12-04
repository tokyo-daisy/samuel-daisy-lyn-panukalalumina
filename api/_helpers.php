
<?php
require_once __DIR__ . '/db.php';

function requireMethod(array $allowed): void {
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed, true)) {
        json_out(['error' => 'Method not allowed'], 405);
    }
}

function bearerToken(): ?string {
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (!$header && function_exists('getallheaders')) {
        foreach (getallheaders() as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $header = $value;
                break;
            }
        }
    }

    return preg_match('/Bearer\s+(.+)$/i', $header, $matches)
        ? trim($matches[1])
        : null;
}

function currentUser(): array {
    $token = bearerToken();

    if (!$token) {
        json_out(['error' => 'Bearer token required'], 401);
    }

    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT id, full_name, username, role, organization_id
         FROM users WHERE id = ?'
    );
    $stmt->execute([(int)$token]);
    $user = $stmt->fetch();

    if (!$user) {
        json_out(['error' => 'Invalid token'], 401);
    }

    return $user;
}

function requireRole(array $user, array $roles): void {
    if (!in_array($user['role'], $roles, true)) {
        json_out(['error' => 'Forbidden: role not allowed'], 403);
    }
}

function inputRequired(array $data, array $fields): void {
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            json_out(['error' => "Missing required field: $field"], 422);
        }
    }
}

function idParam(): int {
    $id = (int)($_GET['id'] ?? 0);

    if ($id < 1) {
        json_out(['error' => 'Valid id query parameter is required'], 422);
    }

    return $id;
}
