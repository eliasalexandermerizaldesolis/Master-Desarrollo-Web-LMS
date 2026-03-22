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
          <h2 class="section-title">Lenguajes de Desarrollo Web</h2>
          <p style="text-align:center; color:#666; margin-bottom:0; font-size:13px;">En el Master en CSS abordamos el ecosistema completo del desarrollo web moderno.</p>
        </article>

        <article class="content-card" id="html5">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Front-end: HTML5, CSS3 y JavaScript</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">HTML5: la estructura semántica de la web</a> Etiquetas semánticas (header, main, section, article, footer), formularios avanzados, atributos data y accesibilidad.</p><span class="news-meta">[Front-end]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="css3"><p><a href="#" class="news-link">CSS3: el lenguaje del diseño visual</a> Variables CSS, Flexbox, Grid, animaciones, filtros, custom properties y todo lo que convierte el HTML plano en interfaces atractivas.</p><span class="news-meta">[Front-end â€” Foco del curso]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="js"><p><a href="#" class="news-link">JavaScript ES6+: interactividad y dinamismo</a> Arrow functions, destructuring, módulos, promesas, async/await y el DOM. La lógica que da vida a las interfaces.</p><span class="news-meta">[Front-end]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="ts"><p><a href="#" class="news-link">TypeScript: JavaScript con tipos</a> Tipado estático, interfaces, genéricos y decoradores. TypeScript mejora la mantenibilidad en proyectos grandes.</p><span class="news-meta">[Front-end avanzado]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="php">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Back-end: PHP, Python y Node.js</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">PHP 8: el lenguaje del servidor web</a> PHP sigue siendo el lenguaje más extendido en el back-end web. Con PHP 8 tenemos JIT, union types, named arguments y match expressions.</p><span class="news-meta">[Back-end]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="python"><p><a href="#" class="news-link">Python: versatilidad y simplicidad</a> Django, Flask y FastAPI hacen de Python una opción potente para APIs REST, data science e inteligencia artificial.</p><span class="news-meta">[Back-end]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="node"><p><a href="#" class="news-link">Node.js: JavaScript en el servidor</a> Event loop, streams, NPM y Express. Node permite usar el mismo lenguaje en front-end y back-end, simplificando el stack.</p><span class="news-meta">[Back-end]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="sql">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Bases de datos: SQL y NoSQL</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">SQL: el lenguaje de consulta universal</a> SELECT, INSERT, UPDATE, DELETE, JOIN, subconsultas y procedimientos almacenados. La base de toda gestión de datos relacionales.</p><span class="news-meta">[Base de datos]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="mysql"><p><a href="#" class="news-link">MySQL: el motor relacional más popular</a> Instalación, configuración, diseño de esquemas, índices y optimización de consultas. Integración con PHP y Node.</p><span class="news-meta">[Base de datos relacional]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="postgresql"><p><a href="#" class="news-link">PostgreSQL: potencia y estándares avanzados</a> Tipos de datos avanzados (JSON, array, hstore), funciones de ventana, CTEs y extensiones como PostGIS.</p><span class="news-meta">[Base de datos relacional avanzada]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body" id="mongodb"><p><a href="#" class="news-link">MongoDB: documentos y flexibilidad NoSQL</a> Colecciones, documentos BSON, aggregation pipeline y Mongoose para Node.js. Ideal para datos no estructurados y prototipos rápidos.</p><span class="news-meta">[Base de datos NoSQL]</span></div></li>
          </ul>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
