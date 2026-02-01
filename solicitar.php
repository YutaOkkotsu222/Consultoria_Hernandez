<?php
$page_title = "Solicitar pedido";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";
require_login();

include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section class="section bg">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-5">
        <div class="text-uppercase small-muted fw-bold">Pedido / Cotización</div>
        <h1 class="fw-black" style="font-weight:900">Solicitar pedido</h1>
        <p class="mt-2">
          Completa tus requerimientos. Se guardarán en la base de datos y recibirás un correo de verificación.
        </p>

        <?php if($flash): ?>
          <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> mt-3"><?= htmlspecialchars($flash['msg']) ?></div>
        <?php endif; ?>

        <div class="kpi-card mt-3">
          <div class="fw-bold">Tu cuenta</div>
          <div class="small-muted"><?= htmlspecialchars(user()['email']) ?></div>
          <div class="small-muted">Nombre: <?= htmlspecialchars(user()['nombre']) ?></div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="split-card">
          <div class="left">
            <form method="post" action="/consultoria_hernandez/php/procesar_solicitud.php" class="row g-3">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
              <div class="col-12">
                <label class="form-label">Servicio *</label>
                <select class="form-select" name="servicio" required>
                  <option value="">Selecciona...</option>
                  <option>Risk Advisory</option>
                  <option>Estrategia</option>
                  <option>Datos y BI</option>
                  <option>Desarrollo Web</option>
                  <option>Automatización</option>
                  <option>Capacitación</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label">Presupuesto (opcional)</label>
                <input class="form-control" name="presupuesto" maxlength="60" placeholder="Ej: $10,000 - $20,000">
              </div>

              <div class="col-12">
                <label class="form-label">Requerimientos / descripción *</label>
                <textarea class="form-control" name="mensaje" rows="6" required placeholder="Describe lo que necesitas, tiempos, funcionalidades, etc."></textarea>
              </div>

              <div class="col-12 d-grid d-md-flex gap-2 justify-content-end">
                <button class="btn btn-brand px-4" type="submit">
                  <i class="bi bi-check2-circle me-2"></i> Enviar pedido
                </button>
              </div>

              <div class="small-muted">
                Nota: si el correo no llega, revisa SPAM. También valida tu configuración SMTP en <code>.env</code>.
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
