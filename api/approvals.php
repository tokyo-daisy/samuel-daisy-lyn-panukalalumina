<?php
require_once __DIR__.'/_auth.php'; require_once __DIR__.'/_rules.php';
if($_SERVER['REQUEST_METHOD']==='GET'){ if($user['role']==='org_officer'){$s=$pdo->prepare('SELECT a.* FROM approvals a JOIN proposals p ON p.id=a.proposal_id WHERE p.officer_id=? ORDER BY a.id DESC');$s->execute([$user['id']]);}else{$s=$pdo->prepare('SELECT * FROM approvals WHERE approver_id=? ORDER BY id DESC');$s->execute([$user['id']]);}jsonResponse($s->fetchAll());}
jsonResponse(['error'=>'Approvals are created through proposals.php?action=decision; direct write is disabled'],405);
