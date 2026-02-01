<?php
$page_title = "Publicaciones";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";
?>
<section class="section">
  <div class="container">
    <div class="text-uppercase small-muted fw-bold">Blog</div>
    <h1 class="fw-black" style="font-weight:900">Publicaciones</h1>
    <p class="mt-2 small-muted">Sección de ejemplo (puedes agregar artículos después).</p>

    <div class="row g-3 mt-2">
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="fw-bold">Cómo definir KPIs sin perder tiempo</div>
          <div class="small-muted mt-2">Guía rápida para medir lo importante sin burocracia.</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="fw-bold">Matriz de riesgos para proyectos</div>
          <div class="small-muted mt-2">Plantilla base y recomendaciones para usarla bien.</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="fw-bold">Buenas prácticas de seguridad en PHP</div>
          <div class="small-muted mt-2">Sesiones, contraseñas, prepared statements y CSRF.</div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
