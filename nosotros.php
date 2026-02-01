<?php
$page_title = "Nosotros";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";
?>
<section class="section bg">
  <div class="container">
    <div class="row gy-4 align-items-center">
      <div class="col-lg-6">
        <div class="text-uppercase small-muted fw-bold">Sobre nosotros</div>
        <h1 class="fw-black" style="font-weight:900">¿Quiénes somos?</h1>
        <p class="mt-3">
          Consultoría Hernandez es una firma boutique enfocada en inteligencia, análisis y estrategia.
          Trabajamos con un enfoque práctico: diagnóstico → plan → ejecución → medición.
        </p>
        <div class="row g-3 mt-2">
          <div class="col-md-6">
            <div class="kpi-card">
              <div class="fw-bold">Misión</div>
              <div class="small-muted">Acompañar a nuestros clientes a tomar decisiones con evidencia.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="kpi-card">
              <div class="fw-bold">Visión</div>
              <div class="small-muted">Ser referencia en consultoría aplicada y soluciones tecnológicas.</div>
            </div>
          </div>
        </div>
        <a class="btn btn-brand mt-4" href="/consultoria_hernandez/contacto.php">Contáctanos</a>
      </div>
      <div class="col-lg-6">
        <div class="split-card">
          <div class="right">
            <div class="fw-bold mb-2">Principios</div>
            <div class="d-grid gap-2">
              <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Claridad y transparencia.</div>
              <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Entregables accionables.</div>
              <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Seguridad y buenas prácticas.</div>
              <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Acompañamiento humano.</div>
            </div>
            <hr>
            <div class="fw-bold">Metodología</div>
            <div class="small-muted">Escuchar → Analizar → Proponer → Implementar → Medir.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
