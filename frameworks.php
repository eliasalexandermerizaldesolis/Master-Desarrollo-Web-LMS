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
          <h2 class="section-title">Frameworks y Librerías</h2>
          <p style="text-align:center; color:#666; margin-bottom:0; font-size:13px;">Conocer los frameworks más usados te hace más productivo y empleable en el mercado actual.</p>
        </article>

        <article class="content-card" id="bootstrap">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">CSS Frameworks</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Bootstrap 5: el framework más popular</a> Sistema de grid de 12 columnas, componentes preconstruidos (navbar, modal, cards), utilidades y temas personalizables mediante SASS.</p><span class="news-meta">[CSS Framework]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="tailwind"><p><a href="#" class="news-link">Tailwind CSS: utility-first CSS</a> Miles de clases de utilidad para construir diseños directamente en el HTML. Sin CSS personalizado, sin conflictos, con purga automática de clases no usadas.</p><span class="news-meta">[CSS Framework â€” utility-first]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="foundation"><p><a href="#" class="news-link">Foundation: el framework profesional</a> Más flexible que Bootstrap, orientado a proyectos enterprise. Excelente soporte de accesibilidad y componentes avanzados para email HTML.</p><span class="news-meta">[CSS Framework]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="react">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">JS Frameworks</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">React: componentes y Virtual DOM</a> Biblioteca de Facebook para construir interfaces con componentes reutilizables. Hooks, Context API, React Router y ecosistema Next.js.</p><span class="news-meta">[JS Framework â€” Meta]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="vue"><p><a href="#" class="news-link">Vue.js: progresivo y amigable</a> Framework progresivo con curva de aprendizaje suave. Composition API, Vuex/Pinia para estado global y Nuxt.js para SSR.</p><span class="news-meta">[JS Framework]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="angular"><p><a href="#" class="news-link">Angular: el framework empresarial</a> Framework completo de Google basado en TypeScript. Inyección de dependencias, módulos, decoradores y herramientas CLI integradas.</p><span class="news-meta">[JS Framework â€” Google]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="laravel">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Frameworks Back-end</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Laravel: el framework PHP elegante</a> Eloquent ORM, Blade templates, Artisan CLI, queues, broadcasting y un ecosistema maduro con Livewire, Inertia.js y Filament.</p><span class="news-meta">[Back-end â€” PHP]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="express"><p><a href="#" class="news-link">Express.js: minimalismo para Node</a> El framework web más usado para Node.js. Middleware, routing, integración con cualquier motor de plantillas y base de datos.</p><span class="news-meta">[Back-end â€” Node.js]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="django"><p><a href="#" class="news-link">Django: baterías incluidas para Python</a> ORM potente, panel de administración automático, sistema de autenticación, gestión de migraciones y seguridad por defecto.</p><span class="news-meta">[Back-end â€” Python]</span></div></li>
          </ul>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
