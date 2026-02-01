<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';

csrf_validate();

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$pass = $_POST['password'] ?? '';

if (!$nombre || !$email || strlen($pass) < 6) {
  $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Verifica tus datos (contraseña mínimo 6).'];
  header("Location: /consultoria_hernandez/register.php");
  exit;
}

try{
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = db()->prepare("INSERT INTO users (nombre, email, telefono, password_hash) VALUES (?,?,?,?)");
  $stmt->execute([$nombre, $email, $telefono, $hash]);

  $_SESSION['user_id'] = (int) db()->lastInsertId();
  $_SESSION['flash'] = ['type'=>'success', 'msg'=>'Cuenta creada. ¡Bienvenido!'];
  header("Location: /consultoria_hernandez/solicitar.php");
  exit;
}catch(PDOException $e){
  if (str_contains($e->getMessage(), 'Duplicate')) {
    $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Ese email ya está registrado.'];
  } else {
    $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Error al registrar.'];
  }
  header("Location: /consultoria_hernandez/register.php");
  exit;
}
