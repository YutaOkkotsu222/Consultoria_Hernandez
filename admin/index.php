<?php
$page_title = "Admin";
require_once __DIR__ . "/../includes/auth.php";
require_admin();

include __DIR__ . "/../includes/header.php";
?>
<nav class="navbar bg-white border-bottom sticky-top">
  <div class="container py-2">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/consultoria_hernandez/">
      <img src="/consultoria_hernandez/assets/img/logo.svg" height="36" alt="Logo">
      <span class="small-muted">Admin</span>
    </a>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="/consultoria_hernandez/">Sitio</a>
      <a class="btn btn-brand" href="/consultoria_hernandez/admin/logout.php">Salir</a>
    </div>
  </div>
</nav>

<?php
// Listados
$contactos = db()->query("SELECT * FROM contactos ORDER BY id DESC LIMIT 200")->fetchAll();
$solicitudes = db()->query("
  SELECT s.*, u.nombre AS cliente, u.email AS cliente_email
  FROM solicitudes s
  JOIN users u ON u.id = s.user_id
  ORDER BY s.id DESC
  LIMIT 200
")->fetchAll();
?>

<section class="section bg">
  <div class="container">
    <div class="d-flex flex-wrap gap-2 align-items-end justify-content-between">
      <div>
        <div class="text-uppercase small-muted fw-bold">Panel</div>
        <h1 class="fw-black" style="font-weight:900">Administración</h1>
        <div class="small-muted">Visualiza contactos y solicitudes (últimos 200).</div>
      </div>
      <div class="d-flex gap-2">
        <span class="badge text-bg-primary align-self-center">Contactos: <?= count($contactos) ?></span>
        <span class="badge text-bg-success align-self-center">Solicitudes: <?= count($solicitudes) ?></span>
      </div>
    </div>

    <div class="row g-4 mt-1">
      <div class="col-lg-6">
        <div class="table-wrap">
          <div class="p-3 border-bottom">
            <div class="fw-bold">Contactos</div>
            <div class="small-muted">Mensajes del formulario de contacto.</div>
          </div>
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>Nombre</th>
                  <th>Email</th>
                  <th>Asunto</th>
                  <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php if(!$contactos): ?>
                  <tr><td colspan="4" class="text-center py-4 small-muted">Sin contactos.</td></tr>
                <?php endif; ?>
                <?php foreach($contactos as $c): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($c['nombre']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td><?= htmlspecialchars($c['asunto']) ?></td>
                    <td class="small-muted"><?= htmlspecialchars($c['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="table-wrap">
          <div class="p-3 border-bottom">
            <div class="fw-bold">Solicitudes</div>
            <div class="small-muted">Pedidos/cotizaciones enviadas por usuarios.</div>
          </div>
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>Folio</th>
                  <th>Cliente</th>
                  <th>Servicio</th>
                  <th>Estado</th>
                  <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php if(!$solicitudes): ?>
                  <tr><td colspan="5" class="text-center py-4 small-muted">Sin solicitudes.</td></tr>
                <?php endif; ?>
                <?php foreach($solicitudes as $s): ?>
                  <tr>
                    <td class="fw-bold"><?= htmlspecialchars($s['folio']) ?></td>
                    <td>
                      <?= htmlspecialchars($s['cliente']) ?><br>
                      <span class="small-muted"><?= htmlspecialchars($s['cliente_email']) ?></span>
                    </td>
                    <td><?= htmlspecialchars($s['servicio']) ?></td>
                    <td>
                      <span class="badge text-bg-<?= $s['estado']==='Recibida'?'primary':($s['estado']==='En proceso'?'warning':'success') ?>">
                        <?= htmlspecialchars($s['estado']) ?>
                      </span>
                    </td>
                    <td class="small-muted"><?= htmlspecialchars($s['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="kpi-card mt-3">
          <div class="fw-bold mb-1">Tip</div>
          <div class="small-muted">
            Si quieres, puedes agregar botones para cambiar el estado (Recibida → En proceso → Finalizada).
            Para la práctica, con ver los registros es suficiente.
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
