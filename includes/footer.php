<footer class="footer">
  <div class="container">
    <div class="row gy-3 align-items-start">
      <div class="col-lg-5">
        <img src="/consultoria_hernandez/assets/img/logo.svg" alt="Logo" height="44" class="mb-2">
        <p class="mb-2">Consultoría boutique enfocada en estrategia, análisis y soluciones tecnológicas para decisiones mejores y más rápidas.</p>
        <div class="small-muted">CDMX · MTY · GDL</div>
      </div>
      <div class="col-lg-3">
        <div class="fw-bold text-white mb-2">Navegación</div>
        <div class="d-grid gap-1">
          <a href="/consultoria_hernandez/">Inicio</a>
          <a href="/consultoria_hernandez/servicios.php">Servicios</a>
          <a href="/consultoria_hernandez/contacto.php">Contacto</a>
          <a href="/consultoria_hernandez/admin/login.php">Admin</a>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="fw-bold text-white mb-2">Contacto</div>
        <div class="d-grid gap-1">
          <span><i class="bi bi-envelope me-2"></i><?= htmlspecialchars(env('COMPANY_INBOX', 'tu_correo@gmail.com')) ?></span>
          <span><i class="bi bi-geo-alt me-2"></i>México</span>
        </div>
      </div>
    </div>
    <hr class="border-light opacity-25 my-4">
    <div class="small-muted">© <?= date('Y') ?> Consultoría Hernandez. Hecho para práctica escolar.</div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/consultoria_hernandez/assets/js/main.js"></script>
</body>
</html>
