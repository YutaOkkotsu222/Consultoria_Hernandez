<?php $u = user(); ?>
<nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom">
  <div class="container py-2">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/consultoria_hernandez/">
      <img src="/consultoria_hernandez/assets/img/logo.svg" alt="Logo" height="38">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/">INICIO</a></li>
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/nosotros.php">NOSOTROS</a></li>
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/servicios.php">¿QUÉ HACEMOS?</a></li>
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/como_trabajamos.php">¿CÓMO TRABAJAMOS?</a></li>
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/contacto.php">CONTACTO</a></li>
        <li class="nav-item"><a class="nav-link" href="/consultoria_hernandez/publicaciones.php">PUBLICACIONES</a></li>
      </ul>

      <div class="d-flex gap-2 align-items-center">
        <a class="btn btn-brand d-none d-lg-inline-flex" href="/consultoria_hernandez/contacto.php">
          <i class="bi bi-telephone me-2"></i> Agendar cita
        </a>

        <?php if($u): ?>
          <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($u['nombre']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/consultoria_hernandez/solicitar.php">Solicitar pedido</a></li>
              <li><a class="dropdown-item" href="/consultoria_hernandez/mis_solicitudes.php">Mis solicitudes</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="/consultoria_hernandez/logout.php">Cerrar sesión</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-outline-dark" href="/consultoria_hernandez/login.php">Entrar</a>
          <a class="btn btn-brand" href="/consultoria_hernandez/register.php">Registro</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
