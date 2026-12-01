
<?php
require_once __DIR__.'/_auth.php';
require_once __DIR__.'/_rules.php';

$m = $_SERVER['REQUEST_METHOD'];
$d = body();

// GET: Display proposals
if ($m === 'GET') {
    if ($user['role'] === 'org_officer') {
        $s = $pdo->prepare(
            'SELECT * FROM proposals WHERE officer_id = ? ORDER BY id DESC'
        );
        $s->execute([$user['id']]);
    } else {
        $stage = roleToStage($user['role']);

        if ($stage === '') {
            jsonResponse(['error' => 'Forbidden'], 403);
        }

        $s = $pdo->prepare(
            "SELECT * FROM proposals
             WHERE status = 'pending' AND current_approver = ?
             ORDER BY id DESC"
        );
        $s->execute([$stage]);
    }

    jsonResponse($s->fetchAll());
}

// POST: Create proposal
if ($m === 'POST' && !isset($_GET['action'])) {
    requireRole($user, ['org_officer']);

    inputRequired($d, ['title', 'description', 'activity_date', 'venue']);

    $org = (int)$user['organization_id'];

    if (!$org) {
        jsonResponse(['error' => 'Officer has no assigned organization'], 409);
    }

    $budget = (float)($d['budget'] ?? 0);

    if ($budget < 0) {
        jsonResponse(['error' => 'Budget cannot be negative'], 422);
    }

    $s = $pdo->prepare(
        "INSERT INTO proposals
        (organization_id, officer_id, title, description, activity_date,
         venue, budget, status, current_approver)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'draft', 'officer')"
    );

    $s->execute([
        $org,
        $user['id'],
        trim($d['title']),
        trim($d['description']),
        $d['activity_date'],
        trim($d['venue']),
        $budget
    ]);

    jsonResponse([
        'id' => (int)$pdo->lastInsertId(),
        'message' => 'Draft proposal created'
    ], 201);
}

// Find proposal
$id = idParam();

$q = $pdo->prepare('SELECT * FROM proposals WHERE id = ?');
$q->execute([$id]);
$p = $q->fetch();

if (!$p) {
    jsonResponse(['error' => 'Proposal not found'], 404);
}

// PUT: Update proposal
if ($m === 'PUT') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $p);

    if (!in_array($p['status'], ['draft', 'returned'], true)) {
        jsonResponse(['error' => 'Only draft or returned proposals can be edited'], 409);
    }

    inputRequired($d, ['title', 'description', 'activity_date', 'venue']);

    $budget = (float)($d['budget'] ?? 0);

    if ($budget < 0) {
        jsonResponse(['error' => 'Budget cannot be negative'], 422);
    }

    $s = $pdo->prepare(
        "UPDATE proposals
         SET title = ?, description = ?, activity_date = ?,
             venue = ?, budget = ?, status = 'draft',
             current_approver = 'officer'
         WHERE id = ?"
    );

    $s->execute([
        $d['title'], $d['description'], $d['activity_date'],
        $d['venue'], $budget, $id
    ]);

    jsonResponse(['message' => 'Proposal updated as draft']);
}

// DELETE: Delete proposal
if ($m === 'DELETE') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $p);

    if (!in_array($p['status'], ['draft', 'returned'], true)) {
        jsonResponse(['error' => 'Only draft or returned proposals can be deleted'], 409);
    }

    $s = $pdo->prepare('DELETE FROM proposals WHERE id = ?');
    $s->execute([$id]);

    jsonResponse(['message' => 'Proposal deleted']);
}

// POST: Submit proposal
if ($m === 'POST' && ($_GET['action'] ?? '') === 'submit') {
    requireRole($user, ['org_officer']);
    assertProposalOwner($user, $p);

    if (!in_array($p['status'], ['draft', 'returned'], true)) {
        jsonResponse(['error' => 'Only draft or returned proposals can be submitted'], 409);
    }

    $s = $pdo->prepare(
        "UPDATE proposals
         SET status = 'pending', current_approver = 'adviser'
         WHERE id = ?"
    );

    $s->execute([$id]);

    jsonResponse(['message' => 'Proposal submitted to Adviser']);
}

// POST: Approver decision
if ($m === 'POST' && ($_GET['action'] ?? '') === 'decision') {
    requireRole($user, ['adviser', 'student_affairs', 'dean']);
    processDecision($pdo, $user, $id, $d);
}

jsonResponse(['error' => 'Method not allowed or invalid action'], 405);
