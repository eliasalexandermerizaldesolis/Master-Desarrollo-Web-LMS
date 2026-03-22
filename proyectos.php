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
          <h2 class="section-title">Proyectos del Curso</h2>
          <p style="text-align:center; color:#666; margin-bottom:0; font-size:13px;">Aprende haciendo. Cada módulo culmina en un proyecto real que podrás añadir a tu portfolio.</p>
        </article>

        <article class="content-card" id="landing">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Proyecto 1: Landing Page Corporativa</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Diseño responsive con Flexbox</a> Construiremos una landing page profesional con hero section, sección de características, testimonios y formulario de contacto. 100% responsive.</p><span class="news-meta">[Habilidades: HTML5, CSS3, Flexbox]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Animaciones de entrada con CSS</a> Elementos que aparecen con fade-in y slide-up al cargar la página. Efectos hover en botones y cards con transiciones suaves.</p><span class="news-meta">[Habilidades: @keyframes, transitions]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="portfolio">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Proyecto 2: Portfolio Personal</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Galería de proyectos con CSS Grid</a> Grid masonry para mostrar trabajos con diferentes proporciones. Filtros de categorías sin JavaScript usando :checked y el selector ~.</p><span class="news-meta">[Habilidades: CSS Grid, pseudoclases]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Modo oscuro con variables CSS</a> Implementación de dark mode usando custom properties y el selector :root. Sin JavaScript, usando prefers-color-scheme.</p><span class="news-meta">[Habilidades: CSS Variables, media queries]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="tienda">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Proyecto 3: Tienda Online</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Catálogo de productos responsive</a> Grid de productos con imágenes, precios, badges y botones de acción. Hover effects con overlay y zoom en imágenes usando solo CSS.</p><span class="news-meta">[Habilidades: CSS Grid, overflow, transform]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Carrito lateral con transición</a> Panel deslizante para el carrito usando position fixed y transition. Backdrop con blur usando backdrop-filter.</p><span class="news-meta">[Habilidades: Position, transitions, backdrop-filter]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="blog">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Proyecto 4: Blog con CMS</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Layout editorial con CSS Grid avanzado</a> Template de blog con sidebar, featured post y lista de artículos. Uso de grid-template-areas para layouts complejos y legibles.</p><span class="news-meta">[Habilidades: CSS Grid, template areas]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="fullstack">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Proyecto 5: App Web Full-stack</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Dashboard de administración</a> Panel con sidebar fija, charts, tablas y formularios. Todas las vistas diseñadas con CSS puro siguiendo un sistema de diseño coherente.</p><span class="news-meta">[Habilidades: Sistema completo CSS]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Sistema de diseño propio</a> Crea tu propio design system con variables CSS, tokens de color, tipografía y componentes reutilizables. La base de cualquier proyecto profesional.</p><span class="news-meta">[Habilidades: Custom properties, metodología BEM]</span></div></li>
          </ul>
          <div class="historico-link"><a href="#">[Ver todos los proyectos]</a></div>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
