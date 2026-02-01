<?php
$page_title = "Contacto";
require_once __DIR__ . "/includes/csrf.php";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section class="section bg">
  <div class="container">
    <div class="row gy-4 align-items-start">
      <div class="col-lg-5">
        <div class="text-uppercase small-muted fw-bold">Envíanos un mensaje</div>
        <h1 class="fw-black" style="font-weight:900">Contáctanos</h1>
        <div class="mt-2">
          <div class="fw-bold">Correo</div>
          <div class="small-muted"><?= htmlspecialchars(env('COMPANY_INBOX', 'tu_correo@gmail.com')) ?></div>
        </div>
        <div class="mt-3">
          <div class="fw-bold">Oficinas</div>
          <div class="small-muted">CDMX · MTY · GDL</div>
        </div>

        <?php if($flash): ?>
          <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> mt-4"><?= htmlspecialchars($flash['msg']) ?></div>
        <?php endif; ?>
      </div>

      <div class="col-lg-7">
        <div class="split-card">
          <div class="left">
            <form method="post" action="/consultoria_hernandez/php/procesar_contacto.php" class="row g-3">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
              <div class="col-12">
                <label class="form-label">Nombre</label>
                <input class="form-control" name="nombre" required maxlength="120">
              </div>
              <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input class="form-control" name="telefono" maxlength="30">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input class="form-control" type="email" name="email" required maxlength="180">
              </div>
              <div class="col-12">
                <label class="form-label">Asunto *</label>
                <input class="form-control" name="asunto" required maxlength="160">
              </div>
              <div class="col-12">
                <label class="form-label">Mensaje</label>
                <textarea class="form-control" name="mensaje" rows="5" required></textarea>
              </div>
              <div class="col-12 d-grid d-md-flex gap-2 justify-content-end">
                <button class="btn btn-brand px-4" type="submit">
                  <i class="bi bi-send me-2"></i> Enviar mensaje
                </button>
              </div>
              <div class="small-muted">Al enviar, guardamos tu mensaje en la base de datos y te mandamos una confirmación por correo.</div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
