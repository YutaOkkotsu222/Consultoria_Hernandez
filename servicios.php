<?php
$page_title = "Servicios";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";
?>
<section class="section">
  <div class="container">
    <div class="text-uppercase small-muted fw-bold">Servicios</div>
    <h1 class="fw-black" style="font-weight:900">¿Qué hacemos?</h1>
    <p class="mt-2 small-muted">Elige un servicio y solicita una cotización desde tu cuenta.</p>

    <div class="row g-3 mt-2">
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-shield-check"></i></div>
          <h5>Risk Advisory</h5>
          <p>Evaluación de riesgos, controles, matrices, seguimiento y mejora continua.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-diagram-3"></i></div>
          <h5>Estrategia</h5>
          <p>Diagnóstico, objetivos, roadmap, OKRs y alineación con el negocio.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-database"></i></div>
          <h5>Datos y BI</h5>
          <p>Modelado, consultas, tableros y reporting automático para decisiones.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-code-slash"></i></div>
          <h5>Desarrollo Web</h5>
          <p>Sitios y sistemas web, panel admin, autenticación y base de datos.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-gear"></i></div>
          <h5>Automatización</h5>
          <p>Procesos con scripts, integraciones y envío de correos automáticos.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-people"></i></div>
          <h5>Capacitación</h5>
          <p>Sesiones y material para que tu equipo opere la solución.</p>
        </div>
      </div>
    </div>

    <div class="split-card mt-4">
      <div class="left">
        <div class="row align-items-center gy-2">
          <div class="col-lg-8">
            <div class="fw-bold fs-4">Pide una cotización</div>
            <div class="small-muted">Regístrate o inicia sesión para enviar tu pedido y recibir el correo de verificación.</div>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a class="btn btn-brand" href="/consultoria_hernandez/solicitar.php">Solicitar pedido</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
