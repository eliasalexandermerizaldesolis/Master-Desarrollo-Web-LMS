<?php include_once 'includes/header.php'; ?>

  <?php include_once 'includes/navbar.php'; ?>


  <!-- ===================== MAIN LAYOUT ===================== -->
  <div class="page-wrapper">
    <div class="layout-container">

      <?php include_once 'includes/sidebar.php'; ?>


      <!-- ===== MAIN CONTENT ===== -->
      <main class="main-content">

        <article class="content-card" id="modulo1">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Módulo 1: Fundamentos de CSS</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Â¿Qué es CSS y cómo funciona?</a> Introducción al lenguaje de estilos en cascada. Cómo el navegador interpreta y aplica las reglas CSS a los elementos HTML.</p><span class="news-meta">[Duración: 45 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Sintaxis y estructura de una regla CSS</a> Aprende cómo se compone una declaración CSS: selector, propiedad y valor. Ejemplos prácticos con los elementos más comunes.</p><span class="news-meta">[Duración: 30 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Formas de incluir CSS en HTML</a> Estilos en línea, en el head y en archivo externo. Cuándo usar cada método y por qué el archivo externo es la mejor práctica.</p><span class="news-meta">[Duración: 20 min]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="modulo2">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Módulo 2: Selectores CSS</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Selectores básicos: etiqueta, clase e ID</a> La diferencia entre seleccionar por tipo de elemento, por clase reutilizable o por identificador único. Ejercicios de especificidad.</p><span class="news-meta">[Duración: 40 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Selectores combinadores y pseudoclases</a> Descendiente, hijo directo, hermano adyacente y general. Pseudoclases :hover, :focus, :nth-child y más.</p><span class="news-meta">[Duración: 55 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Pseudoelementos ::before y ::after</a> Cómo añadir contenido decorativo o funcional sin modificar el HTML. Casos de uso reales: iconos, numeraciones, efectos.</p><span class="news-meta">[Duración: 35 min]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="modulo3">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Módulo 3: Box Model</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Content, padding, border y margin</a> El modelo de caja explicado a fondo. Cómo cada capa afecta al tamaño final del elemento y su relación con los elementos vecinos.</p><span class="news-meta">[Duración: 50 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">box-sizing: border-box y content-box</a> Por qué border-box simplifica el cálculo de anchos. Cuándo y cómo aplicarlo globalmente en tus proyectos.</p><span class="news-meta">[Duración: 25 min]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="modulo4">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Módulo 4: Layouts con Flexbox y Grid</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Flexbox: ejes, alineación y distribución</a> Domina flex-direction, justify-content, align-items y flex-wrap. Construye menús, cards y layouts de forma ágil.</p><span class="news-meta">[Duración: 70 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">CSS Grid: filas, columnas y áreas</a> Define estructuras bidimensionales complejas. Grid-template-areas para layouts semánticos y legibles.</p><span class="news-meta">[Duración: 80 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Combinar Flexbox y Grid en proyectos reales</a> Cuándo usar cada sistema. Estrategias para mezclarlos sin generar conflictos ni complejidad innecesaria.</p><span class="news-meta">[Duración: 45 min]</span></div></li>
          </ul>
        </article>

        <article class="content-card" id="modulo5">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Módulo 5: Animaciones y Transiciones</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Transiciones CSS: suavidad en los cambios</a> Propiedad transition, timing functions (ease, linear, cubic-bezier) y cómo aplicarlas a hover, focus y cambios de estado.</p><span class="news-meta">[Duración: 40 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Animaciones con @keyframes</a> Crea secuencias de animación propias. Propiedades animation-name, duration, iteration-count, direction y fill-mode.</p><span class="news-meta">[Duración: 60 min]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Transforms: rotate, scale, translate y skew</a> Modifica la apariencia visual sin afectar el flujo del documento. Combina transforms con transiciones para efectos sorprendentes.</p><span class="news-meta">[Duración: 50 min]</span></div></li>
          </ul>
          <div class="historico-link"><a href="#">[Ver todo el temario]</a></div>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
