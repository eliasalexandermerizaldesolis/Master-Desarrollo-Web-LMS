  <!-- ===================== NAVBAR ===================== -->
  <!-- 
    MODULARIZACIÓN PHP (DRY - Don't Repeat Yourself):
    Al colocar toda la etiqueta <nav> aquí, si el día de mañana agregamos 
    un nuevo botón al menú, sólamente tendremos que modificar este archivo 
    y automáticamente se actualizará en index.php, contacto.php, blog.php, etc.
  -->
  <nav class="navbar" id="navbar">
    <div class="navbar-inner">
      <!-- BOTÓN MENÚ MÓVIL (Agregado para Responsive con JS Vanilla) -->
      <button class="mobile-menu-btn" id="mobileMenuBtn">
        ☰ Navegación
      </button>

      <ul class="nav-list" id="navlist">
        <li class="nav-item"><a href="index.php" class="nav-active">Inicio</a></li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="contenido.php">Contenido <span class="nav-arrow">▾</span></a>
          <ul class="dropdown">
            <li class="dropdown-heading">Módulos</li>
            <li><a href="contenido.php">Módulo 1: Fundamentos</a></li>
            <li><a href="contenido.php">Módulo 2: Selectores</a></li>
            <li><a href="contenido.php">Módulo 3: Box Model</a></li>
            <li><a href="contenido.php">Módulo 4: Layouts</a></li>
            <li><a href="contenido.php">Módulo 5: Animaciones</a></li>
          </ul>
        </li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="requerimientos.php">Requerimientos <span class="nav-arrow">▾</span></a>
          <ul class="dropdown">
            <li class="dropdown-heading">Requisitos previos</li>
            <li><a href="requerimientos.php">Conocimientos básicos HTML</a></li>
            <li><a href="requerimientos.php">Editor de código</a></li>
            <li><a href="requerimientos.php">Navegador moderno</a></li>
            <li><a href="requerimientos.php">Ganas de aprender</a></li>
          </ul>
        </li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="lenguajes.php">Lenguajes <span class="nav-arrow">▾</span></a>
          <ul class="dropdown dropdown--wide">
            <li class="dropdown-heading">Front-end</li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◈</span> HTML5</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◈</span> CSS3</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◈</span> JavaScript ES6+</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◈</span> TypeScript</a></li>
            <li class="dropdown-divider"></li>
            <li class="dropdown-heading">Back-end</li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◉</span> PHP 8</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◉</span> Python</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◉</span> Node.js</a></li>
            <li class="dropdown-divider"></li>
            <li class="dropdown-heading">Bases de datos</li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◆</span> SQL</a></li>
            <li><a href="lenguajes.php"><span class="dropdown-icon">◆</span> MySQL</a></li>
          </ul>
        </li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="frameworks.php">Frameworks <span class="nav-arrow">▾</span></a>
          <ul class="dropdown dropdown--wide">
            <li class="dropdown-heading">JS Frameworks</li>
            <li><a href="frameworks.php"><span class="dropdown-icon">◉</span> React</a></li>
            <li><a href="frameworks.php"><span class="dropdown-icon">◉</span> Vue.js</a></li>
            <li><a href="frameworks.php"><span class="dropdown-icon">◉</span> Angular</a></li>
            <li class="dropdown-divider"></li>
            <li class="dropdown-heading">Back-end</li>
            <li><a href="frameworks.php"><span class="dropdown-icon">◆</span> Laravel</a></li>
            <li><a href="frameworks.php"><span class="dropdown-icon">◆</span> Express.js</a></li>
          </ul>
        </li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="proyectos.php">Proyectos <span class="nav-arrow">▾</span></a>
          <ul class="dropdown">
            <li class="dropdown-heading">Proyectos del curso</li>
            <li><a href="proyectos.php">Landing page corporativa</a></li>
            <li><a href="proyectos.php">Portfolio personal</a></li>
            <li><a href="proyectos.php">Tienda online</a></li>
            <li><a href="proyectos.php">Blog con CMS</a></li>
            <li><a href="proyectos.php">App web full-stack</a></li>
          </ul>
        </li>
        <li class="nav-item nav-item--has-dropdown">
          <a href="instructor.php">El instructor <span class="nav-arrow">▾</span></a>
          <ul class="dropdown">
            <li class="dropdown-heading">Sobre Víctor</li>
            <li><a href="instructor.php">Biografía</a></li>
            <li><a href="instructor.php">Experiencia profesional</a></li>
            <li><a href="https://victorroblesweb.es" target="_blank">victorroblesweb.es</a></li>
          </ul>
        </li>
        <li class="nav-item"><a href="resenas.php">Reseñas</a></li>
        <li class="nav-item"><a href="blog.php">Blog</a></li>
        <li class="nav-item"><a href="contacto.php">Contacto</a></li>
      </ul>
    </div>
  </nav>
