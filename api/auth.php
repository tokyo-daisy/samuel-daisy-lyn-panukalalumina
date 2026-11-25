<?php
require_once __DIR__.'/_db.php';
requireMethod(['POST']); $d=body(); inputRequired($d,['username','password']);
$s=$pdo->prepare('SELECT id,full_name,username,password_hash,role,organization_id FROM users WHERE username=?'); $s->execute([trim($d['username'])]); $u=$s->fetch();
if(!$u || !password_verify($d['password'],$u['password_hash'])) jsonResponse(['error'=>'Invalid username or password'],401); unset($u['password_hash']);
jsonResponse(['message'=>'Login successful','token'=>(string)$u['id'],'user'=>$u]);
