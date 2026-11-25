<?php
// Simple demo bearer token: the user's numeric ID. Replace with signed/expiring tokens before production.
require_once __DIR__.'/_db.php';
$user=currentUser($pdo);
