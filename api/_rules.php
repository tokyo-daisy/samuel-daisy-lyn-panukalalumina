<?php
function roleToStage(string $role): string { return ['adviser'=>'adviser','student_affairs'=>'student_affairs','dean'=>'dean'][$role] ?? ''; }
function assertProposalOwner(array $user,array $proposal): void { if($user['role']!=='org_officer' || (int)$user['id']!==(int)$proposal['officer_id'] || (int)$user['organization_id']!==(int)$proposal['organization_id']) jsonResponse(['error'=>'You may only manage proposals for your own organization'],403); }
function processDecision(PDO $pdo,array $user,int $proposalId,array $data): void {
 inputRequired($data,['decision','remarks']); if(!in_array($data['decision'],['approved','returned'],true)) jsonResponse(['error'=>'decision must be approved or returned'],422);
 $stage=roleToStage($user['role']); if($stage==='') jsonResponse(['error'=>'Only approvers can decide'],403);
 $pdo->beginTransaction(); try { $q=$pdo->prepare('SELECT * FROM proposals WHERE id=? FOR UPDATE'); $q->execute([$proposalId]); $p=$q->fetch(); if(!$p){$pdo->rollBack();jsonResponse(['error'=>'Proposal not found'],404);} if($p['status']!=='pending' || $p['current_approver']!==$stage){$pdo->rollBack();jsonResponse(['error'=>'Rule failed: proposal is not waiting for your approval stage'],409);}
 $a=$pdo->prepare('INSERT INTO approvals(proposal_id,approver_id,approver_role,decision,remarks) VALUES(?,?,?,?,?)'); $a->execute([$proposalId,$user['id'],$user['role'],$data['decision'],trim($data['remarks'])]);
 if($data['decision']==='returned') { $u=$pdo->prepare("UPDATE proposals SET status='returned',current_approver='officer' WHERE id=?"); $u->execute([$proposalId]); }
 elseif($stage==='adviser') { $u=$pdo->prepare("UPDATE proposals SET current_approver='student_affairs' WHERE id=?"); $u->execute([$proposalId]); }
 elseif($stage==='student_affairs') { $u=$pdo->prepare("UPDATE proposals SET current_approver='dean' WHERE id=?"); $u->execute([$proposalId]); }
 else { $u=$pdo->prepare("UPDATE proposals SET status='approved',current_approver='none' WHERE id=?"); $u->execute([$proposalId]); }
 $pdo->commit(); jsonResponse(['message'=>'Decision saved','proposal_id'=>$proposalId,'decision'=>$data['decision']],200);
 } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();jsonResponse(['error'=>'Could not save decision'],500);} }
