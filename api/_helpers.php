
<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function jsonResponse($data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function body(): array {
    $v = json_decode(file_get_contents('php://input'), true);
    return is_array($v) ? $v : [];
}

function requireMethod(array $allowed): void {
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed, true)) {
        jsonResponse(['error' => 'Method not allowed'], 405);
    }
}

function bearerToken(): ?string {
    $h = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (!$h && function_exists('getallheaders')) {
        $headers = getallheaders();

        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $h = $value;
                break;
            }
        }
    }

    return preg_match('/Bearer\s+(.+)$/i', $h, $m)
        ? trim($m[1])
        : null;
}

function currentUser(PDO $pdo): array {
    $token = bearerToken();

    if (!$token) {
        jsonResponse(['error' => 'Bearer token required'], 401);
    }

    $s = $pdo->prepare(
        'SELECT id, full_name, username, role, organization_id
         FROM users WHERE id = ?'
    );

    $s->execute([(int)$token]);
    $u = $s->fetch();

    if (!$u) {
        jsonResponse(['error' => 'Invalid token'], 401);
    }

    return $u;
}

function requireRole(array $user, array $roles): void {
    if (!in_array($user['role'], $roles, true)) {
        jsonResponse(['error' => 'Forbidden: role not allowed'], 403);
    }
}

function inputRequired(array $data, array $fields): void {
    foreach ($fields as $f) {
        if (!isset($data[$f]) || trim((string)$data[$f]) === '') {
            jsonResponse(['error' => "Missing required field: $f"], 422);
        }
    }
}

function idParam(): int {
    $id = (int)($_GET['id'] ?? 0);

    if ($id < 1) {
        jsonResponse(['error' => 'Valid id query parameter is required'], 422);
    }

    return $id;
}
