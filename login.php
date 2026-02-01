<?php
$page_title = "Iniciar sesión";
require_once __DIR__ . "/includes/csrf.php";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section class="section bg">
  <div class="container">
    <div class="auth-card bg-white p-4 p-md-5">
      <h1 class="fw-black" style="font-weight:900">Iniciar sesión</h1>
      <p class="small-muted">Accede para solicitar pedidos y ver tu historial.</p>

      <?php if($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <form method="post" action="/consultoria_hernandez/php/procesar_login.php" class="row g-3">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-12">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required maxlength="180">
        </div>
        <div class="col-12">
          <label class="form-label">Contraseña</label>
          <input class="form-control" type="password" name="password" required minlength="6">
        </div>
        <div class="col-12 d-grid">
          <button class="btn btn-brand btn-lg" type="submit">Entrar</button>
        </div>
      </form>

      <div class="mt-3 small-muted">
        ¿No tienes cuenta? <a href="/consultoria_hernandez/register.php">Regístrate</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
