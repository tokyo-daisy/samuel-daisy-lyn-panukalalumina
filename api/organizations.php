<?php
require_once __DIR__.'/_auth.php'; require_once __DIR__.'/_rules.php';
$m=$_SERVER['REQUEST_METHOD'];
if($m==='GET'){ $s=$pdo->query('SELECT * FROM organizations ORDER BY id'); jsonResponse($s->fetchAll()); }
requireRole($user,['adviser','student_affairs','dean']); $d=body();
switch($m){case 'POST': inputRequired($d,['organization_name']); $s=$pdo->prepare('INSERT INTO organizations(organization_name,description,status) VALUES(?,?,?)'); $s->execute([trim($d['organization_name']),$d['description']??null,$d['status']??'active']); jsonResponse(['id'=>(int)$pdo->lastInsertId(),'message'=>'Organization created'],201);
case 'PUT': $id=idParam(); inputRequired($d,['organization_name','status']); $s=$pdo->prepare('UPDATE organizations SET organization_name=?,description=?,status=? WHERE id=?'); $s->execute([trim($d['organization_name']),$d['description']??null,$d['status'],$id]); jsonResponse(['message'=>$s->rowCount()?'Organization updated':'No change or not found']);
case 'DELETE': $id=idParam(); $s=$pdo->prepare('DELETE FROM organizations WHERE id=?'); try{$s->execute([$id]);jsonResponse(['message'=>'Organization deleted']);}catch(PDOException $e){jsonResponse(['error'=>'Organization is in use and cannot be deleted'],409);} default: jsonResponse(['error'=>'Method not allowed'],405);}
