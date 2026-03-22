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
          <h2 class="section-title">Reseñas de Alumnos</h2>
          <p style="text-align:center; color:#666; margin-bottom:20px; font-size:13px;">Lo que dicen los más de 50.000 alumnos que ya han completado el Master en CSS.</p>
        </article>

        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Valoraciones destacadas</h2>
          <ul class="news-list">
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">â˜…â˜…â˜…â˜…â˜… â€” María G., diseñadora gráfica</a> "Llevaba años haciendo diseño para imprenta y quería pasarme al mundo digital. Este curso me dio exactamente lo que necesitaba. Ahora trabajo como diseñadora web freelance."</p><span class="news-meta">[Diseñadora web â€” Madrid]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">â˜…â˜…â˜…â˜…â˜… â€” Carlos M., desarrollador junior</a> "Venía con nociones básicas de CSS y después del curso conseguí mi primer empleo como maquetador front-end. La explicación de Flexbox y Grid es la mejor que he visto."</p><span class="news-meta">[Desarrollador front-end â€” Barcelona]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">â˜…â˜…â˜…â˜…â˜† â€” Ana R., desarrolladora PHP</a> "Siempre fui más de back-end y el CSS me daba miedo. Víctor explica todo con mucha claridad y paciencia. Ahora me manejo sola en el front-end."</p><span class="news-meta">[Desarrolladora full-stack â€” Valencia]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">â˜…â˜…â˜…â˜…â˜… â€” Jorge P., estudiante</a> "Empecé sin saber nada de programación web. El ritmo del curso es perfecto: cada concepto se explica con ejemplos reales y los proyectos ayudan a afianzar lo aprendido."</p><span class="news-meta">[Estudiante â€” Sevilla]</span></div></li>
            <li class="news-item"><span class="news-icon"></span><div class="news-body"><p><a href="#" class="news-link">â˜…â˜…â˜…â˜…â˜… â€” Laura T., community manager</a> "Quería entender cómo funcionan las webs que gestiono. Ahora puedo hacer pequeños cambios de diseño yo misma sin depender del desarrollador para todo."</p><span class="news-meta">[Community Manager â€” Bilbao]</span></div></li>
          </ul>
          <div class="historico-link"><a href="#">[Ver todas las reseñas]</a></div>
        </article>

        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Deja tu reseña</h2>
          <form class="login-form" style="max-width:500px; margin:0 auto;">
            <label for="rev-nombre">Tu nombre:</label>
            <input type="text" id="rev-nombre" class="form-input" placeholder="Nombre y apellido" />
            <label for="rev-ciudad">Ciudad:</label>
            <input type="text" id="rev-ciudad" class="form-input" placeholder="Tu ciudad" />
            <label for="rev-texto">Tu opinión:</label>
            <textarea id="rev-texto" class="form-input" rows="4" style="resize:vertical;" placeholder="Cuéntanos tu experiencia con el curso..."></textarea>
            <button type="submit" class="btn-green" style="align-self:flex-start; margin-top:10px;">Enviar reseña</button>
          </form>
        </article>

      </main>
    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>
