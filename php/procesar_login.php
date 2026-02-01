<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';

csrf_validate();

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = db()->prepare("SELECT id, password_hash FROM users WHERE email=?");
$stmt->execute([$email]);
$u = $stmt->fetch();

if (!$u || !password_verify($pass, $u['password_hash'])) {
  $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Credenciales incorrectas.'];
  header("Location: /consultoria_hernandez/login.php");
  exit;
}

$_SESSION['user_id'] = (int)$u['id'];
$_SESSION['flash'] = ['type'=>'success', 'msg'=>'Sesión iniciada.'];
header("Location: /consultoria_hernandez/solicitar.php");
exit;
