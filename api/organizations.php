
<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_helpers.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM organizations ORDER BY id');
    $stmt->execute();

    json_out($stmt->fetchAll());
}

requireRole($user, ['adviser', 'student_affairs', 'dean']);

$data = json_in();

switch ($method) {
    case 'POST':
        inputRequired($data, ['organization_name']);

        $stmt = $pdo->prepare(
            'INSERT INTO organizations
            (organization_name, description, status)
            VALUES (?, ?, ?)'
        );

        $stmt->execute([
            trim($data['organization_name']),
            $data['description'] ?? null,
            $data['status'] ?? 'active'
        ]);

        json_out([
            'id' => (int)$pdo->lastInsertId(),
            'message' => 'Organization created'
        ], 201);

    case 'PUT':
        $id = idParam();
        inputRequired($data, ['organization_name', 'status']);

        $stmt = $pdo->prepare(
            'UPDATE organizations
             SET organization_name = ?, description = ?, status = ?
             WHERE id = ?'
        );

        $stmt->execute([
            trim($data['organization_name']),
            $data['description'] ?? null,
            $data['status'],
            $id
        ]);

        json_out([
            'message' => $stmt->rowCount()
                ? 'Organization updated'
                : 'No change or not found'
        ]);

    case 'DELETE':
        $id = idParam();

        try {
            $stmt = $pdo->prepare(
                'DELETE FROM organizations WHERE id = ?'
            );
            $stmt->execute([$id]);

            json_out(['message' => 'Organization deleted']);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            json_out([
                'error' => 'Organization is in use and cannot be deleted'
            ], 409);
        }

    default:
        json_out(['error' => 'Method not allowed'], 405);
}
