<?php
require_once __DIR__ . '/_helpers.php';
$configFile = __DIR__ . '/config.local.php';
$config = require (file_exists($configFile) ? $configFile : __DIR__ . '/config.local.example.php');
try { $pdo = new PDO('mysql:host='.$config['host'].';dbname='.$config['database'].';charset=utf8mb4', $config['username'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch (PDOException $e) { jsonResponse(['error'=>'Database connection failed. Check api/config.local.php.'], 500); }
