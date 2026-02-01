<?php
// includes/config.php
// Carga variables desde .env (si existe) y provee helper env()

function load_env(string $path): void {
  if (!file_exists($path)) return;

  $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) continue;

    $pos = strpos($line, '=');
    if ($pos === false) continue;

    $key = trim(substr($line, 0, $pos));
    $val = trim(substr($line, $pos + 1));

    // quita comillas
    if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
        (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
      $val = substr($val, 1, -1);
    }

    $_ENV[$key] = $val;
  }
}

function env(string $key, $default = null) {
  return $_ENV[$key] ?? $default;
}

load_env(__DIR__ . '/../.env');

date_default_timezone_set('America/Mexico_City');
session_start();
