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
          <h2 class="section-title">Â¿Qué necesitas para empezar?</h2>
          <p style="text-align:center; color:#666; margin-bottom:20px; font-size:13px;">Este curso está diseñado para ser accesible. Los requisitos son mínimos y están al alcance de cualquiera.</p>
        </article>

        <article class="content-card" id="html">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Conocimientos básicos de HTML</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Estructura básica de un documento HTML</a> Debes conocer las etiquetas fundamentales: html, head, body, div, p, h1-h6, a, img, ul, li. No es necesario ser experto.</p><span class="news-meta">[Requisito básico]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Atributos HTML: class, id, href, src</a> Entender cómo funcionan los atributos es esencial para conectar HTML con CSS correctamente.</p><span class="news-meta">[Requisito básico]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="editor">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Editor de código recomendado</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Visual Studio Code (recomendado)</a> Gratuito, multiplataforma y con soporte nativo para HTML y CSS. Instala las extensiones Live Server y Prettier para una mejor experiencia.</p><span class="news-meta">[Gratuito â€” code.visualstudio.com]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Alternativas: Sublime Text, Atom, WebStorm</a> Cualquier editor con resaltado de sintaxis es válido. Lo importante es sentirse cómodo con la herramienta.</p><span class="news-meta">[Opcional]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="navegador">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Navegador moderno con DevTools</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Google Chrome o Mozilla Firefox</a> Las herramientas de desarrollo integradas (F12) son imprescindibles para depurar CSS. Aprenderás a usarlas durante el curso.</p><span class="news-meta">[Requisito básico]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">DevTools: panel Elements y Styles</a> Ver y modificar estilos en tiempo real directamente en el navegador. Fundamental para entender la cascada y la especificidad.</p><span class="news-meta">[Se aprende en el curso]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="actitud">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Actitud y constancia</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Practica cada día aunque sea 20 minutos</a> La constancia supera al talento. CSS es una habilidad que mejora con la práctica repetida y la experimentación.</p><span class="news-meta">[Consejo del instructor]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">No memorices, entiende los conceptos</a> CSS tiene lógica interna. Una vez que la entiendes, puedes deducir la solución a cualquier problema sin necesidad de memorizar propiedades.</p><span class="news-meta">[Consejo del instructor]</span></div></li>
          </ul>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
