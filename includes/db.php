<?php
// includes/db.php
require_once __DIR__ . '/config.php';

function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;

  $host = env('DB_HOST', '127.0.0.1');
  $name = env('DB_NAME', 'consultoria_hernandez_db');
  $user = env('DB_USER', 'root');
  $pass = env('DB_PASS', '');
  $charset = env('DB_CHARSET', 'utf8mb4');

  $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";
  $opt = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];

  $pdo = new PDO($dsn, $user, $pass, $opt);
  return $pdo;
}
