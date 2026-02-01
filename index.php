<?php
$page_title = "Inicio";
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";
?>
<header class="hero">
  <div class="hero-swoosh" aria-hidden="true"></div>
  <div class="container py-5">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7">
        <span class="badge rounded-pill px-3 py-2 mb-3">Risk Advisory · Estrategia · Tecnología</span>
        <h1>Impulsamos decisiones mejor informadas<br>con soluciones reales</h1>
        <p class="mt-3">
          En Consultoría Hernandez transformamos información en acciones: diagnóstico, estrategia e implementación.
          Tu proyecto avanza con claridad, tiempos y métricas.
        </p>

        <div class="d-flex gap-2 flex-wrap mt-4">
          <a class="btn btn-brand btn-lg" href="/consultoria_hernandez/contacto.php">
            <i class="bi bi-chat-dots me-2"></i> Hablar con un asesor
          </a>
          <a class="btn btn-outline-light btn-lg" href="/consultoria_hernandez/servicios.php">
            Ver servicios <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>

        <div class="d-flex gap-4 mt-4 text-white-50">
          <div><span class="text-white fw-bold">+25</span><br>Proyectos</div>
          <div><span class="text-white fw-bold">3</span><br>Ciudades</div>
          <div><span class="text-white fw-bold">24/7</span><br>Seguimiento</div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="kpi-card">
          <div class="d-flex align-items-start gap-3">
            <div class="icon-circle"><i class="bi bi-graph-up"></i></div>
            <div>
              <div class="fw-bold">Diagnóstico rápido</div>
              <div class="small-muted">Identificamos riesgos, oportunidades y un plan de acción con entregables claros.</div>
            </div>
          </div>
          <hr>
          <div class="d-flex align-items-start gap-3">
            <div class="icon-circle"><i class="bi bi-shield-check"></i></div>
            <div>
              <div class="fw-bold">Ejecución con control</div>
              <div class="small-muted">KPIs, cronograma y comunicación semanal para que nada se “pierda”.</div>
            </div>
          </div>
          <hr>
          <div class="d-flex align-items-start gap-3">
            <div class="icon-circle"><i class="bi bi-people"></i></div>
            <div>
              <div class="fw-bold">Equipo cercano</div>
              <div class="small-muted">Asesoría humana + análisis técnico: decisiones accionables.</div>
            </div>
          </div>
          <a class="btn btn-brand w-100 mt-3" href="/consultoria_hernandez/solicitar.php">
            Solicitar pedido / cotización
          </a>
          <div class="small-muted mt-2">* Requiere iniciar sesión.</div>
        </div>
      </div>
    </div>
  </div>
</header>

<section class="section bg">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2 class="fw-black" style="font-weight:900">¿Quiénes somos?</h2>
        <p class="mt-3">
          Somos una consultoría especializada en análisis, estrategia y soluciones tecnológicas.
          Creemos que una buena decisión, con información correcta en el momento adecuado, marca la diferencia.
        </p>
        <div class="d-grid gap-2 mt-3">
          <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Escuchamos necesidades de información.</div>
          <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Anticipamos cambios con señales tempranas.</div>
          <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Integramos análisis técnico y estrategia humana.</div>
          <div class="d-flex gap-2"><i class="bi bi-check2-circle text-success"></i> Convertimos datos en decisiones accionables.</div>
        </div>
        <a class="btn btn-brand mt-4" href="/consultoria_hernandez/nosotros.php">Sobre nosotros</a>
      </div>

      <div class="col-lg-6">
        <div class="split-card">
          <div class="right">
            <div class="fw-bold mb-2">Lo que entregamos</div>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="service-card">
                  <div class="icon-circle mb-2"><i class="bi bi-file-earmark-text"></i></div>
                  <h5>Reporte ejecutivo</h5>
                  <p>Resumen con hallazgos, riesgos, recomendaciones y próximos pasos.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="service-card">
                  <div class="icon-circle mb-2"><i class="bi bi-kanban"></i></div>
                  <h5>Roadmap</h5>
                  <p>Plan de trabajo con tiempos, responsables y métricas de avance.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="service-card">
                  <div class="icon-circle mb-2"><i class="bi bi-code-slash"></i></div>
                  <h5>Implementación</h5>
                  <p>Desarrollo web, automatización, bases de datos y despliegue.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="service-card">
                  <div class="icon-circle mb-2"><i class="bi bi-person-check"></i></div>
                  <h5>Acompañamiento</h5>
                  <p>Sesiones y soporte durante el proceso para asegurar resultados.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <div class="text-uppercase small-muted fw-bold">Servicios</div>
        <h2 class="fw-black" style="font-weight:900">¿Qué hacemos?</h2>
      </div>
      <a class="btn btn-outline-dark" href="/consultoria_hernandez/servicios.php">Ver todos</a>
    </div>

    <div class="row g-3">
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-shield"></i></div>
          <h5>Gestión de riesgos</h5>
          <p>Identificación, evaluación y planes de mitigación para proyectos y procesos.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-bar-chart"></i></div>
          <h5>Inteligencia y análisis</h5>
          <p>Dashboards, métricas y reportes para convertir datos en decisiones.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="service-card">
          <div class="icon-circle mb-2"><i class="bi bi-globe2"></i></div>
          <h5>Soluciones web</h5>
          <p>Sitios y sistemas con PHP + MySQL, autenticación y panel administrativo.</p>
        </div>
      </div>
    </div>

    <div class="split-card mt-4">
      <div class="left">
        <div class="row align-items-center gy-2">
          <div class="col-lg-8">
            <div class="fw-bold fs-4">¿Listo para iniciar?</div>
            <div class="small-muted">Envíanos tu mensaje o solicita una cotización. Te respondemos por correo.</div>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a class="btn btn-brand" href="/consultoria_hernandez/contacto.php"><i class="bi bi-telephone me-2"></i>Agendar cita</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
