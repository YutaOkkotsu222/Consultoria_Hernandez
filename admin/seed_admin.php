<?php
require_once __DIR__ . "/../includes/db.php";

// Crea un admin demo si no existe.
// URL: http://localhost/consultoria_hernandez/admin/seed_admin.php

$nombre = "Admin";
$email = "admin@consultoriahernandez.com";
$pass = "Admin123";

$stmt = db()->prepare("SELECT id FROM admin_users WHERE email=?");
$stmt->execute([$email]);
$exists = $stmt->fetch();

if ($exists) {
  echo "✅ Admin ya existe: {$email}";
  exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = db()->prepare("INSERT INTO admin_users (nombre, email, password_hash) VALUES (?,?,?)");
$stmt->execute([$nombre, $email, $hash]);

echo "✅ Admin creado.<br>Email: {$email}<br>Password: {$pass}";
