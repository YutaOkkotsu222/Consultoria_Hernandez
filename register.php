<?php
$page_title = "Registro";
require_once __DIR__ . "/includes/csrf.php";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section class="section bg">
  <div class="container">
    <div class="auth-card bg-white p-4 p-md-5">
      <h1 class="fw-black" style="font-weight:900">Crear cuenta</h1>
      <p class="small-muted">Regístrate para solicitar pedidos y recibir verificación por correo.</p>

      <?php if($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <form method="post" action="/consultoria_hernandez/php/procesar_registro.php" class="row g-3">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-12">
          <label class="form-label">Nombre</label>
          <input class="form-control" name="nombre" required maxlength="120">
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required maxlength="180">
        </div>
        <div class="col-md-6">
          <label class="form-label">Teléfono</label>
          <input class="form-control" name="telefono" maxlength="30">
        </div>
        <div class="col-12">
          <label class="form-label">Contraseña</label>
          <input class="form-control" type="password" name="password" required minlength="6">
          <div class="small-muted mt-1">Mínimo 6 caracteres.</div>
        </div>
        <div class="col-12 d-grid">
          <button class="btn btn-brand btn-lg" type="submit">Registrarme</button>
        </div>
      </form>

      <div class="mt-3 small-muted">
        ¿Ya tienes cuenta? <a href="/consultoria_hernandez/login.php">Inicia sesión</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
