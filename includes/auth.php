<?php
// includes/auth.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function user(): ?array {
  if (empty($_SESSION['user_id'])) return null;
  static $cached = null;
  if ($cached) return $cached;

  $stmt = db()->prepare("SELECT id, nombre, email, telefono, created_at FROM users WHERE id=?");
  $stmt->execute([$_SESSION['user_id']]);
  $cached = $stmt->fetch() ?: null;
  return $cached;
}

function require_login(): void {
  if (!user()) {
    header("Location: /consultoria_hernandez/login.php");
    exit;
  }
}

function is_admin_logged(): bool {
  return !empty($_SESSION['admin_id']);
}

function require_admin(): void {
  if (!is_admin_logged()) {
    header("Location: /consultoria_hernandez/admin/login.php");
    exit;
  }
}
