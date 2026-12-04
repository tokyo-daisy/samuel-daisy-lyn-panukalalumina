
<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_rules.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];
$data = json_in();

// GET: Display proposals.
if ($method === 'GET') {
    if ($user['role'] === 'org_officer') {
        $stmt = $pdo->prepare(
            'SELECT * FROM proposals
             WHERE officer_id = ?
             ORDER BY id DESC'
        );
        $stmt->execute([$user['id']]);
    } else {
        $stage = roleToStage($user['role']);

        if ($stage === '') {
            json_out(['error' => 'Forbidden'], 403);
        }

        $stmt = $pdo->prepare(
            "SELECT * FROM proposals
             WHERE status = 'pending'
             AND current_approver = ?
             ORDER BY id DESC"
        );
        $stmt->execute([$stage]);
    }

    json_out($stmt->fetchAll());
}

// POST: Create proposal.
if ($method === 'POST' && !isset($_GET['action'])) {
    requireRole($user, ['org_officer']);

    inputRequired($data, [
        'title',
        'description',
        'activity_date',
        'venue'
    ]);

    $organizationId = (int)$user['organization_id'];

    if (!$organizationId) {
        json_out([
            'error' => 'Officer has no assigned organization'
        ], 409);
    }

    $budget = (float)($data['budget'] ?? 0);

    if ($budget < 0) {
        json_out(['error' => 'Budget cannot be negative'], 422);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO proposals
        (organization_id, officer_id, title, description, activity_date,
         venue, budget, status, current_approver)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'draft', 'officer')"
    );

    $stmt->execute([
        $organizationId,
        $user['id'],
        trim($data['title']),
        trim($data['description']),
        $data['activity_date'],
        trim($data['venue']),
        $budget
    ]);

    json_out([
        'id' => (int)$pdo->lastInsertId(),
        'message' => 'Draft proposal created'
    ], 201);
}

// Other actions require a valid proposal ID.
$id = idParam();

$stmt = $pdo->prepare(
    'SELECT * FROM proposals WHERE id = ?'
);
$stmt->execute([$id]);
$proposal = $stmt->fetch();

if (!$proposal) {
    json_out(['error' => 'Proposal not found'], 404);
}

// PUT: Update proposal.
if ($method === 'PUT') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $proposal);

    if (!in_array($proposal['status'], ['draft', 'returned'], true)) {
        json_out([
            'error' => 'Only draft or returned proposals can be edited'
        ], 409);
    }

    inputRequired($data, [
        'title',
        'description',
        'activity_date',
        'venue'
    ]);

    $budget = (float)($data['budget'] ?? 0);

    if ($budget < 0) {
        json_out(['error' => 'Budget cannot be negative'], 422);
    }

    $stmt = $pdo->prepare(
        "UPDATE proposals
         SET title = ?, description = ?, activity_date = ?,
             venue = ?, budget = ?, status = 'draft',
             current_approver = 'officer'
         WHERE id = ?"
    );

    $stmt->execute([
        trim($data['title']),
        trim($data['description']),
        $data['activity_date'],
        trim($data['venue']),
        $budget,
        $id
    ]);

    json_out(['message' => 'Proposal updated as draft']);
}

// DELETE: Delete proposal.
if ($method === 'DELETE') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $proposal);

    if (!in_array($proposal['status'], ['draft', 'returned'], true)) {
        json_out([
            'error' => 'Only draft or returned proposals can be deleted'
        ], 409);
    }

    $stmt = $pdo->prepare(
        'DELETE FROM proposals WHERE id = ?'
    );
    $stmt->execute([$id]);

    json_out(['message' => 'Proposal deleted']);
}

// POST: Submit proposal.
if ($method === 'POST' && ($_GET['action'] ?? '') === 'submit') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $proposal);

    if (!in_array($proposal['status'], ['draft', 'returned'], true)) {
        json_out([
            'error' => 'Only draft or returned proposals can be submitted'
        ], 409);
    }

    $stmt = $pdo->prepare(
        "UPDATE proposals
         SET status = 'pending', current_approver = 'adviser'
         WHERE id = ?"
    );
    $stmt->execute([$id]);

    json_out(['message' => 'Proposal submitted to Adviser']);
}

// POST: Approver decision.
if ($method === 'POST' && ($_GET['action'] ?? '') === 'decision') {
    requireRole($user, ['adviser', 'student_affairs', 'dean']);

    processDecision($pdo, $user, $id, $data);
}

json_out([
    'error' => 'Method not allowed or invalid action'
], 405);
