<?php
$page_title = "Admin - Login";
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/csrf.php";

if (!empty($_SESSION['admin_id'])) {
  header("Location: /consultoria_hernandez/admin/index.php");
  exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . "/../includes/header.php";
?>
<nav class="navbar bg-white border-bottom">
  <div class="container py-2">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/consultoria_hernandez/">
      <img src="/consultoria_hernandez/assets/img/logo.svg" height="36" alt="Logo">
    </a>
    <a class="btn btn-outline-dark" href="/consultoria_hernandez/">Volver</a>
  </div>
</nav>

<section class="section bg">
  <div class="container">
    <div class="auth-card bg-white p-4 p-md-5">
      <h1 class="fw-black" style="font-weight:900">Panel Admin</h1>
      <p class="small-muted">Acceso solo administradores.</p>

      <?php if($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <form method="post" action="/consultoria_hernandez/admin/login.php" class="row g-3">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-12">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="col-12">
          <label class="form-label">Contraseña</label>
          <input class="form-control" type="password" name="password" required>
        </div>
        <div class="col-12 d-grid">
          <button class="btn btn-brand btn-lg" type="submit">Entrar</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>

<?php
// Procesa login (mismo archivo para simplificar)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

csrf_validate();
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = db()->prepare("SELECT id, password_hash FROM admin_users WHERE email=?");
$stmt->execute([$email]);
$adm = $stmt->fetch();

if (!$adm || !password_verify($pass, $adm['password_hash'])) {
  $_SESSION['flash'] = ['type'=>'danger','msg'=>'Credenciales de admin incorrectas.'];
  header("Location: /consultoria_hernandez/admin/login.php");
  exit;
}

$_SESSION['admin_id'] = (int)$adm['id'];
header("Location: /consultoria_hernandez/admin/index.php");
exit;
?>
