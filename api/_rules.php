
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/_helpers.php';

function roleToStage(string $role): string {
    return [
        'adviser' => 'adviser',
        'student_affairs' => 'student_affairs',
        'dean' => 'dean'
    ][$role] ?? '';
}

function assertProposalOwner(array $user, array $proposal): void {
    if (
        $user['role'] !== 'org_officer' ||
        (int)$user['id'] !== (int)$proposal['officer_id'] ||
        (int)$user['organization_id'] !== (int)$proposal['organization_id']
    ) {
        json_out([
            'error' => 'You may only manage proposals for your own organization'
        ], 403);
    }
}

function processDecision(PDO $pdo, array $user, int $proposalId, array $data): void {
    inputRequired($data, ['decision', 'remarks']);

    if (!in_array($data['decision'], ['approved', 'returned'], true)) {
        json_out(['error' => 'decision must be approved or returned'], 422);
    }

    $stage = roleToStage($user['role']);

    if ($stage === '') {
        json_out(['error' => 'Only approvers can decide'], 403);
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT * FROM proposals WHERE id = ? FOR UPDATE'
        );
        $stmt->execute([$proposalId]);
        $proposal = $stmt->fetch();

        if (!$proposal) {
            $pdo->rollBack();
            json_out(['error' => 'Proposal not found'], 404);
        }

        if (
            $proposal['status'] !== 'pending' ||
            $proposal['current_approver'] !== $stage
        ) {
            $pdo->rollBack();
            json_out([
                'error' => 'Rule failed: proposal is not waiting for your approval stage'
            ], 409);
        }

        $approval = $pdo->prepare(
            'INSERT INTO approvals
            (proposal_id, approver_id, approver_role, decision, remarks)
            VALUES (?, ?, ?, ?, ?)'
        );

        $approval->execute([
            $proposalId,
            $user['id'],
            $user['role'],
            $data['decision'],
            trim($data['remarks'])
        ]);

        if ($data['decision'] === 'returned') {
            $update = $pdo->prepare(
                "UPDATE proposals
                 SET status = 'returned', current_approver = 'officer'
                 WHERE id = ?"
            );
        } elseif ($stage === 'adviser') {
            $update = $pdo->prepare(
                "UPDATE proposals
                 SET current_approver = 'student_affairs'
                 WHERE id = ?"
            );
        } elseif ($stage === 'student_affairs') {
            $update = $pdo->prepare(
                "UPDATE proposals
                 SET current_approver = 'dean'
                 WHERE id = ?"
            );
        } else {
            $update = $pdo->prepare(
                "UPDATE proposals
                 SET status = 'approved', current_approver = 'none'
                 WHERE id = ?"
            );
        }

        $update->execute([$proposalId]);
        $pdo->commit();

        json_out([
            'message' => 'Decision saved',
            'proposal_id' => $proposalId,
            'decision' => $data['decision']
        ]);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        json_out(['error' => 'Could not save decision'], 500);
    }
}
