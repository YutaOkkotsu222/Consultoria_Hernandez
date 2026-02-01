<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/mailer.php';

csrf_validate();

$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$email = trim($_POST['email'] ?? '');
$asunto = trim($_POST['asunto'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if (!$nombre || !$email || !$asunto || !$mensaje) {
  $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Completa los campos obligatorios.'];
  header("Location: /consultoria_hernandez/contacto.php");
  exit;
}

// Guardar en BD
$stmt = db()->prepare("INSERT INTO contactos (nombre, telefono, email, asunto, mensaje) VALUES (?,?,?,?,?)");
$stmt->execute([$nombre, $telefono, $email, $asunto, $mensaje]);

$inbox = env('COMPANY_INBOX', env('SMTP_USER'));

$bodyEmpresa = "
  <h2>Nuevo contacto - Consultoría Hernandez</h2>
  <p><b>Nombre:</b> ".htmlspecialchars($nombre)."</p>
  <p><b>Teléfono:</b> ".htmlspecialchars($telefono ?: '-')."</p>
  <p><b>Email:</b> ".htmlspecialchars($email)."</p>
  <p><b>Asunto:</b> ".htmlspecialchars($asunto)."</p>
  <p><b>Mensaje:</b><br>".nl2br(htmlspecialchars($mensaje))."</p>
";

$bodyCliente = "
  <h2>¡Recibimos tu mensaje!</h2>
  <p>Hola <b>".htmlspecialchars($nombre)."</b>,</p>
  <p>Gracias por contactar a <b>Consultoría Hernandez</b>. En breve te responderemos.</p>
  <p><b>Resumen:</b> ".htmlspecialchars($asunto)."</p>
  <hr>
  <p style='color:#6B7280'>Este correo es automático. Si no solicitaste esto, puedes ignorarlo.</p>
";

send_mail($inbox, "Nuevo contacto: {$asunto}", $bodyEmpresa);
send_mail($email, "Confirmación de contacto - Consultoría Hernandez", $bodyCliente);

$_SESSION['flash'] = ['type'=>'success', 'msg'=>'Mensaje enviado. Revisa tu correo para la confirmación.'];
header("Location: /consultoria_hernandez/contacto.php");
exit;
