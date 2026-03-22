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
          <h2 class="section-title">Contacto</h2>
          <p style="text-align:center; color:#666; margin-bottom:20px; font-size:13px;">Â¿Tienes dudas sobre el curso, necesitas soporte técnico o quieres colaborar? Escríbenos.</p>
        </article>

        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Formulario de Contacto</h2>
          <form class="contact-form">
            <div class="form-row">
              <div class="form-group">
                <label for="c-nombre">Nombre completo:</label>
                <input type="text" id="c-nombre" class="form-input" placeholder="Tu nombre" />
              </div>
              <div class="form-group">
                <label for="c-email">Correo electrónico:</label>
                <input type="email" id="c-email" class="form-input" placeholder="tu@email.com" />
              </div>
            </div>
            <div class="form-group">
              <label for="c-asunto">Asunto:</label>
              <input type="text" id="c-asunto" class="form-input" placeholder="Â¿En qué podemos ayudarte?" />
            </div>
            <div class="form-group">
              <label for="c-mensaje">Mensaje:</label>
              <textarea id="c-mensaje" class="form-input" rows="6" style="resize:vertical;" placeholder="Escribe tu mensaje aquí..."></textarea>
            </div>
            <button type="submit" class="btn-green" style="padding: 8px 24px; font-size:12px;">Enviar mensaje</button>
          </form>
        </article>

        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Otras formas de contacto</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="https://victorroblesweb.es" class="news-link" target="_blank">Web oficial: victorroblesweb.es</a> Visita la web principal del instructor para ver todos los cursos disponibles, blog, recursos gratuitos y noticias del sector.</p><span class="news-meta">[Web oficial]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="https://victorroblesweb.es/academy" class="news-link" target="_blank">Academia: victorroblesweb.es/academy</a> Accede a la plataforma de cursos completa. Más de 20 masters de desarrollo web con soporte, comunidad y certificados.</p><span class="news-meta">[Plataforma de cursos]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">Soporte técnico para alumnos</a> Si ya eres alumno y tienes problemas de acceso o dudas técnicas sobre el contenido, abre un ticket desde el área privada de alumnos.</p><span class="news-meta">[Solo alumnos]</span></div></li>
          </ul>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
