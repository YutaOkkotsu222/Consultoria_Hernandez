<?php
$page_title = "Mis solicitudes";
require_once __DIR__ . "/includes/auth.php";
require_login();

include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$stmt = db()->prepare("SELECT id, servicio, presupuesto, estado, folio, created_at FROM solicitudes WHERE user_id=? ORDER BY id DESC");
$stmt->execute([user()['id']]);
$rows = $stmt->fetchAll();
?>
<section class="section bg">
  <div class="container">
    <div class="d-flex flex-wrap gap-2 align-items-end justify-content-between">
      <div>
        <div class="text-uppercase small-muted fw-bold">Cuenta</div>
        <h1 class="fw-black" style="font-weight:900">Mis solicitudes</h1>
        <div class="small-muted">Historial de pedidos/cotizaciones que has enviado.</div>
      </div>
      <a class="btn btn-brand" href="/consultoria_hernandez/solicitar.php">Nueva solicitud</a>
    </div>

    <div class="table-wrap mt-4">
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>Folio</th>
              <th>Servicio</th>
              <th>Presupuesto</th>
              <th>Estado</th>
              <th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!$rows): ?>
              <tr><td colspan="5" class="text-center py-5 small-muted">Aún no tienes solicitudes.</td></tr>
            <?php endif; ?>
            <?php foreach($rows as $r): ?>
              <tr>
                <td class="fw-bold"><?= htmlspecialchars($r['folio']) ?></td>
                <td><?= htmlspecialchars($r['servicio']) ?></td>
                <td><?= htmlspecialchars($r['presupuesto'] ?: '-') ?></td>
                <td>
                  <span class="badge text-bg-<?= $r['estado']==='Recibida'?'primary':($r['estado']==='En proceso'?'warning':'success') ?>">
                    <?= htmlspecialchars($r['estado']) ?>
                  </span>
                </td>
                <td class="small-muted"><?= htmlspecialchars($r['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
