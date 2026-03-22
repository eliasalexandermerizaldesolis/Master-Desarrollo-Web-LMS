<?php include_once 'includes/header.php'; ?>

  <?php include_once 'includes/navbar.php'; ?>


  <!-- ===================== MAIN LAYOUT ===================== -->
  <div class="page-wrapper">
    <div class="layout-container">

      <?php include_once 'includes/sidebar.php'; ?>


      <!-- ===== MAIN CONTENT ===== -->
      <main class="main-content">

        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">El Instructor</h2>
          <div class="instructor-profile">
            <img src="../img/paven.png" alt="Víctor Robles" class="instructor-avatar" />
            <div class="instructor-info">
              <h3 class="instructor-name">Víctor Robles WEB</h3>
              <p class="instructor-bio">Desarrollador web fullstack con más de 10 años de experiencia. Fundador de victorroblesweb.es y creador de los masters más completos de desarrollo web en español.</p>
            </div>
          </div>
        </article>

        <article class="content-card" id="bio">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Biografía</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Inicios en el desarrollo web</a> Víctor comenzó su camino en el desarrollo web con HTML y CSS básico, para posteriormente adentrarse en PHP, JavaScript y los frameworks más modernos del mercado.</p><span class="news-meta">[Trayectoria]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Fundación de victorroblesweb.es</a> Creó su plataforma de formación online con la misión de ofrecer cursos de desarrollo web de calidad en español, accesibles para todos los niveles.</p><span class="news-meta">[2013 â€” Presente]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Más de 50.000 alumnos formados</a> Sus cursos han ayudado a miles de desarrolladores a conseguir su primer empleo en el sector tecnológico o a mejorar sus habilidades profesionales.</p><span class="news-meta">[Logro]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="experiencia">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Experiencia Profesional</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Desarrollo full-stack con PHP y JavaScript</a> Proyectos web para empresas de diversos sectores: e-commerce, ERPs a medida, portales corporativos y aplicaciones web progresivas (PWA).</p><span class="news-meta">[Back-end & Front-end]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Arquitectura y diseño de sistemas</a> Diseño de arquitecturas escalables, microservicios, APIs REST y gestión de bases de datos relacionales y NoSQL en entornos de producción.</p><span class="news-meta">[Arquitectura]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="cursos">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Otros Cursos Disponibles</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Master en JavaScript</a> Desde los fundamentos hasta ES2024, frameworks modernos, Node.js y testing. El curso más completo de JavaScript en español.</p><span class="news-meta">[Disponible en victorroblesweb.es]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Master en PHP y Laravel</a> PHP orientado a objetos, patrones de diseño, Laravel 11, APIs REST con Sanctum y despliegue en producción.</p><span class="news-meta">[Disponible en victorroblesweb.es]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Master en Frameworks JS</a> React, Vue.js y Angular en un mismo curso. Aprende los tres y elige el que mejor se adapte a tu perfil y proyectos.</p><span class="news-meta">[Disponible en victorroblesweb.es]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Master en webs full-stack</a> El curso definitivo para convertirte en desarrollador full-stack completo: front-end, back-end, bases de datos y despliegue.</p><span class="news-meta">[Disponible en victorroblesweb.es]</span></div></li>
          </ul>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
