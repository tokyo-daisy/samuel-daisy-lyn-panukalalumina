
<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/_auth.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($user['role'] === 'org_officer') {
        $stmt = $pdo->prepare(
            'SELECT a.*
             FROM approvals a
             JOIN proposals p ON p.id = a.proposal_id
             WHERE p.officer_id = ?
             ORDER BY a.id DESC'
        );

        $stmt->execute([$user['id']]);
    } else {
        $stmt = $pdo->prepare(
            'SELECT * FROM approvals
             WHERE approver_id = ?
             ORDER BY id DESC'
        );

        $stmt->execute([$user['id']]);
    }

    json_out($stmt->fetchAll());
}

json_out([
    'error' => 'Approvals are created through proposals.php?action=decision; direct write is disabled'
], 405);
