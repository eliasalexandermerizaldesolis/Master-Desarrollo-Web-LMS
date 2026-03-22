      <!-- ===== SIDEBAR ===== -->
      <!-- 
        MODULARIZACIÓN PHP:
        La barra lateral contiene los formularios de Login. 
        Más adelante agregaremos "method='POST' action='login.php'" a estos formularios
        para conectarlos con la base de datos MySQL (nuestro Back-end).
      -->
      <aside class="sidebar">

        <!-- Widget: Login (Conectado a Backend PHP) -->
        <div class="widget">
          <div class="widget-header">
            <h3 class="widget-title">Entrar a la web</h3>
          </div>
          <div class="widget-body">
            
            <?php if(isset($_SESSION['usuario_nombre'])): ?>
                <!-- VISTA SI EL USUARIO ESTÁ LOGUEADO -->
                <p>¡Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>!</p>
                <p style="font-size: 11px; color: #666; margin-bottom: 10px;">Tu rol actual es: <?php echo htmlspecialchars($_SESSION['usuario_rol']); ?></p>
                
                <form action="logout.php" method="POST">
                    <button type="submit" class="btn-green" style="background: linear-gradient(to bottom, #d9534f, #c9302c); border-color: #ac2925;">Cerrar sesión</button>
                </form>
                
                <ul class="widget-links" style="margin-top: 15px;">
                  <?php if(isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'profesor'): ?>
                      <!-- VISTA PROFESOR: Rutas Administrativas -->
                      <li><strong style="color:var(--color-primary); font-size: 11px;">-- MODO PROFESOR (BLOG) --</strong></li>
                      <li><a href="crear_noticia.php">Añadir Noticia (Admin Panel)</a></li>
                      <li><a href="panel_noticias.php">Mis Publicaciones (C.R.U.D)</a></li>
                      <li><strong style="color:#0056b3; font-size: 11px; display:block; margin-top:8px;">-- AULA VIRTUAL (NUEVO) --</strong></li>
                      <li><a href="gestionar_cursos.php">Gestor de Cursos y Videos</a></li>
                  <?php else: ?>
                      <!-- VISTA ALUMNO (LMS Fase 3): Tablero Académico Público -->
                      <li><strong style="color:var(--color-primary); font-size: 11px;">-- MODO ALUMNO --</strong></li>
                      <li><a href="aula_virtual.php">📚 Cursos Disponibles</a></li>
                  <?php endif; ?>
                </ul>

            <?php else: ?>
                <!-- VISTA SI NO HAY SESIÓN (Muestra el formulario) -->
                
                <!-- Feedback visual: ¿Hubo un error de Login? -->
                <?php if(isset($_SESSION['error_login'])): ?>
                    <p style="color: red; font-size: 12px; margin-bottom: 8px; font-weight: bold; text-align: center;">
                        <?php 
                            echo $_SESSION['error_login']; 
                            unset($_SESSION['error_login']); // Borramos el error tras mostrarlo 
                        ?>
                    </p>
                <?php endif; ?>

                <form class="login-form" action="login.php" method="POST">
                  <!-- REQUIRED: Validación básica HTML5 -->
                  <label for="user1">Usuario:</label>
                  <input type="text" id="user1" name="usuario" class="form-input" required />
                  <label for="pass1">Contraseña:</label>
                  <input type="password" id="pass1" name="contrasena" class="form-input" required />
                  <button type="submit" class="btn-green">Entrar</button>
                </form>
                
                <ul class="widget-links">
                  <li><a href="#">Zona de Alumnos</a></li>
                  <li><a href="#">Zona del Profesor</a></li>
                </ul>
            <?php endif; ?>
            
          </div>
        </div>

        <!-- Widget: Aula Virtual 1 -->
        <div class="widget">
          <div class="widget-header">
            <h3 class="widget-title">Aula virtual 1</h3>
          </div>
          <div class="widget-body">
            <form class="login-form">
              <label for="user2">Nombre de usuario</label>
              <input type="text" id="user2" name="usuario2" class="form-input" />
              <label for="pass2">Contraseña</label>
              <input type="password" id="pass2" name="contrasena2" class="form-input" />
              <button type="submit" class="btn-green">Entrar</button>
            </form>
          </div>
        </div>

        <!-- Widget: Enlaces de interés -->
        <div class="widget">
          <div class="widget-header">
            <h3 class="widget-title">Enlaces de interés</h3>
          </div>
          <div class="widget-body">
            <ul class="link-list">
              <li><a href="#">Master en JavaScript</a></li>
              <li><a href="#">Master en PHP</a></li>
              <li><a href="#">Master en webs full-stack</a></li>
            </ul>
          </div>
        </div>

        <!-- Widget: Frase Aleatoria (Consumiendo APIs externas con JS Fetch) -->
        <div class="widget widget-frase">
          <div class="widget-body">
            <p class="meta-text" style="font-style: italic; color: #555;">
              <strong>💭 Pensamiento dev (AJAX API):</strong><br /><br/>
              <!-- 
                DOM MANIPULATION:
                Los atributos "id" no tienen un estilo gráfico aquí, tienen una función de apuntadores tácticos 
                para que el motor JavaScript ('document.getElementById("textoFrase")') inyecte la respuesta JSON externa sin recargar 1 milímetro de pantalla. 
              -->
              <span id="textoFrase">"El código es poesía procesada por un compilador."</span>
            </p>
            <button id="btnNuevaFrase" class="sidebar-link" style="background:none; border:none; color:var(--color-primary); cursor:pointer; padding:0; margin-top:8px; font-weight:bold; text-decoration:underline;">↺ Traer consejo asincrónico</button>
          </div>
        </div>

      </aside>
      <!-- /SIDEBAR -->
