<?php
// includes/mailer.php
require_once __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function mailer(): PHPMailer {
  $autoload = __DIR__ . '/../vendor/autoload.php';
  if (!file_exists($autoload)) {
    throw new RuntimeException("Falta vendor/. Ejecuta: composer install");
  }
  require_once $autoload;

  $mail = new PHPMailer(true);
  $mail->isSMTP();
  $mail->Host = env('SMTP_HOST', 'smtp.gmail.com');
  $mail->SMTPAuth = true;
  $mail->Username = env('SMTP_USER');
  $mail->Password = env('SMTP_PASS');
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port = (int) env('SMTP_PORT', 587);

  $mail->CharSet = 'UTF-8';
  $mail->setFrom(env('SMTP_USER'), env('SMTP_FROM_NAME', 'Consultoría Hernandez'));
  return $mail;
}

function send_mail(string $to, string $subject, string $html, string $alt = ''): bool {
  try{
    $mail = mailer();
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $html;
    $mail->AltBody = $alt ?: strip_tags($html);
    $mail->send();
    return true;
  }catch(Throwable $e){
    // log simple
    error_log("MAIL ERROR: " . $e->getMessage());
    return false;
  }
}
