<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/mailer.php';

require_login();
csrf_validate();

$servicio = trim($_POST['servicio'] ?? '');
$presupuesto = trim($_POST['presupuesto'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if (!$servicio || !$mensaje) {
  $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Completa los campos obligatorios.'];
  header("Location: /consultoria_hernandez/solicitar.php");
  exit;
}

$folio = strtoupper(bin2hex(random_bytes(4))) . "-" . date("ymd");

$stmt = db()->prepare("INSERT INTO solicitudes (user_id, servicio, presupuesto, mensaje, folio) VALUES (?,?,?,?,?)");
$stmt->execute([user()['id'], $servicio, $presupuesto, $mensaje, $folio]);

$inbox = env('COMPANY_INBOX', env('SMTP_USER'));
$clienteEmail = user()['email'];
$clienteNombre = user()['nombre'];

$bodyCliente = "
  <h2>Pedido recibido ✅</h2>
  <p>Hola <b>".htmlspecialchars($clienteNombre)."</b>,</p>
  <p>Recibimos tu solicitud. Este correo sirve como <b>verificación</b> con el resumen de lo que pediste.</p>
  <p><b>Folio:</b> ".htmlspecialchars($folio)."</p>
  <p><b>Servicio:</b> ".htmlspecialchars($servicio)."</p>
  <p><b>Presupuesto:</b> ".htmlspecialchars($presupuesto ?: '-')."</p>
  <p><b>Requerimientos:</b><br>".nl2br(htmlspecialchars($mensaje))."</p>
  <hr>
  <p style='color:#6B7280'>En breve un asesor se pondrá en contacto contigo.</p>
";

$bodyEmpresa = "
  <h2>Nueva solicitud - Consultoría Hernandez</h2>
  <p><b>Folio:</b> ".htmlspecialchars($folio)."</p>
  <p><b>Cliente:</b> ".htmlspecialchars($clienteNombre)." (".htmlspecialchars($clienteEmail).")</p>
  <p><b>Servicio:</b> ".htmlspecialchars($servicio)."</p>
  <p><b>Presupuesto:</b> ".htmlspecialchars($presupuesto ?: '-')."</p>
  <p><b>Requerimientos:</b><br>".nl2br(htmlspecialchars($mensaje))."</p>
";

send_mail($clienteEmail, "Verificación de pedido ({$folio}) - Consultoría Hernandez", $bodyCliente);
send_mail($inbox, "Nueva solicitud ({$folio}) - {$clienteNombre}", $bodyEmpresa);

$_SESSION['flash'] = ['type'=>'success', 'msg'=>"Solicitud enviada. Folio: {$folio}. Revisa tu correo."];
header("Location: /consultoria_hernandez/solicitar.php");
exit;
