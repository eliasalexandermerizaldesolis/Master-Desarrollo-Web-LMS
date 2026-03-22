<?php
// === PROTECCIÓN DE SESIONES ===
// No queremos que visitantes que no han puesto la contraseña vean el panel
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php');
    exit;
}

// Conectamos a la BD usando PDO
include_once 'includes/header.php';
require_once 'config/database.php';

try {
    // EL C.R.U.D. -> La 'R' de Read (Leer tabla personalizada)
    // Extraemos solo las noticias cuyo autor sea exactamente el ID de la persona logueada.
    $sql = "SELECT id, titulo, fecha, categoria_id FROM noticias WHERE autor_id = :autor ORDER BY fecha DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute(['autor' => $_SESSION['usuario_id']]);
    
    // fetchAll() guarda todas las filas que encontró en la variable de arreglo bidimensional $mis_noticias
    $mis_noticias = $stmt->fetchAll();
} catch (Exception $e) {
    die("Error crítico de base de datos: " . $e->getMessage());
}
?>

  <?php include_once 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <div class="layout-container">

      <?php include_once 'includes/sidebar.php'; ?>

      <!-- ===== PANEL PRINCIPAL ===== -->
      <main class="main-content">
        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Mi Panel de Administración</h2>

          <!-- 
            FEEDBACK VISUAL MEDIANTE URL (Variables GET) 
            Si en eliminar_noticia.php mandamos a redireccionar a "panel_noticias.php?mensaje=Borrado",
            aquí detectamos el "?mensaje" y lo mostramos como alerta verde usando PHP.
          -->
          <?php if(isset($_GET['mensaje'])): ?>
              <div style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #c3e6cb;">
                  ✅ <?php echo htmlspecialchars($_GET['mensaje']); ?>
              </div>
          <?php endif; ?>

          <!-- ESTRUCTURA DE TABLA CLÁSICA HTML -->
          <table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px;">
              <thead>
                  <tr style="background-color: #f4f4f4; border-bottom: 2px solid var(--color-primary); color: #333; text-align: left;">
                      <th style="padding: 10px;">ID</th>
                      <th style="padding: 10px;">Título del Artículo</th>
                      <th style="padding: 10px;">Publicado en</th>
                      <th style="padding: 10px;">Opciones</th>
                  </tr>
              </thead>
              <tbody>
                  <?php if (empty($mis_noticias)): ?>
                      <tr>
                          <td colspan="4" style="padding: 15px; text-align: center; color: #777;">
                              No tienes noticias publicadas todavía. ¡Ve a Añadir Noticia!
                          </td>
                      </tr>
                  <?php else: ?>
                      <!-- BUCLE PHP: Repetimos esta Fila de la tabla (<tr>) por cada noticia encontrada -->
                      <?php foreach($mis_noticias as $noticia): ?>
                      <tr style="border-bottom: 1px solid #ddd;">
                          <td style="padding: 10px;">#<?php echo $noticia['id']; ?></td>
                          <td style="padding: 10px; font-weight: bold; color: var(--color-primary);"><?php echo htmlspecialchars($noticia['titulo']); ?></td>
                          <td style="padding: 10px; color: #555;"><?php echo date('d/m/Y', strtotime($noticia['fecha'])); ?></td>
                          <td style="padding: 10px; font-weight: bold;">
                              <!--
                                C.R.U.D -> BOTONES UPDATE & DELETE 
                                Pasamos el "id" único del articulo directamente por el enlace de la URL (?) 
                                para que el otro archivo sepa a quien editar o a quien matar.
                              -->
                              <a href="editar_noticia.php?id=<?php echo $noticia['id']; ?>" style="color: #0056b3; text-decoration: none;">✏️ Editar</a> 
                              &nbsp; | &nbsp;
                              <!-- 
                                BOTÓN AJAX (ASINCRONO):
                                En vez de un enlace <a href> que recarga la página navegando a otro archivo PHP, 
                                usamos un <button> normal y le enseñamos a guardar en secreto el ID via 'data-id'. 
                                Nuestro main.js leerá ese ID para el FETCH.
                              -->
                              <button type="button" class="btn-borrar-ajax" data-id="<?php echo $noticia['id']; ?>" style="color: #dc3545; background: none; border: none; font-size: 13px; font-weight: bold; cursor: pointer; text-decoration: none; padding: 0;">🗑️ Borrar Silencioso</button>
                          </td>
                      </tr>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </tbody>
          </table>

        </article>
      </main>

    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>


