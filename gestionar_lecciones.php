<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
include_once 'includes/header.php';
require_once 'config/database.php';

$capitulo_id = $_GET['capitulo_id'] ?? null;
if (!$capitulo_id) die("ERROR: ID de capítulo omitido por navegador.");

// SEGURIDAD Y CONTEXTO: Traer datos del Capítulo y verificar que sea legítimo del Profesor Activo
$sqlContext = "SELECT cap.id, cap.titulo as titulo_cap, c.id as curso_id, c.titulo as titulo_curso 
               FROM capitulos cap 
               INNER JOIN cursos c ON cap.curso_id = c.id 
               WHERE cap.id = :cap_id AND c.profesor_id = :prof";
$stmtCheck = $db->prepare($sqlContext);
$stmtCheck->execute(['cap_id' => $capitulo_id, 'prof' => $_SESSION['usuario_id']]);
$contexto = $stmtCheck->fetch();

if (!$contexto) die("ERROR MASIVO: Intentas acceder a lecciones que no te corresponden.");

$mensaje = '';

// RECEPTORES DE FORMULARIO: INSERCIÓN DE NUEVO VIDEO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_video = trim($_POST['titulo_video'] ?? '');
    $url_youtube = trim($_POST['url_video'] ?? '');
    
    if (!empty($titulo_video) && !empty($url_youtube)) {
        try {
            // Un pequeño parche de limpieza: Si el profesor pega un link entero de youtube,
            // podemos extraer sólo el ID del video o guardar el enlace entero. En este desarrollo guardamos el enlace entero (Vimeo / Youtube)
            $stmtIn = $db->prepare("INSERT INTO lecciones_video (capitulo_id, titulo, url_video_embebido) VALUES (:cap, :tit, :url)");
            $stmtIn->execute(['cap' => $capitulo_id, 'tit' => $titulo_video, 'url' => $url_youtube]);
            
            header("Location: gestionar_lecciones.php?capitulo_id=$capitulo_id&mensaje=Video+Añadido+Visualmente");
            exit;
        } catch(Exception $e) {
            $mensaje = "Error Guardando Video: " . $e->getMessage();
        }
    } else {
        $mensaje = "Escribe título y URL válidas obligatoriamente.";
    }
}

// BUCLES LÓGICOS: EXTRAER VÍDEOS ALMACENADOS PARA ESTE CAPÍTULO
$stmtLecs = $db->prepare("SELECT * FROM lecciones_video WHERE capitulo_id = :cap ORDER BY id ASC");
$stmtLecs->execute(['cap' => $capitulo_id]);
$lecciones = $stmtLecs->fetchAll();
?>

  <?php include_once 'includes/navbar.php'; ?>
  <div class="page-wrapper">
    <div class="layout-container">
      <?php include_once 'includes/sidebar.php'; ?>
      
      <main class="main-content">
        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          
          <div style="margin-bottom: 25px; border-bottom: 2px solid var(--color-primary); padding-bottom: 10px;">
              <h2 class="section-title" style="margin:0; text-align:left;">
                  Módulo: <span style="color:#666;">"<?php echo htmlspecialchars($contexto['titulo_cap']); ?>"</span>
              </h2>
              <p style="margin:0; font-size:12px; color:#888;">Pertenece al Curso: <?php echo htmlspecialchars($contexto['titulo_curso']); ?></p>
          </div>

          <?php if(isset($_GET['mensaje'])): ?>
              <p style="color: #155724; background-color: #d4edda; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb;">✅ <?php echo htmlspecialchars($_GET['mensaje']); ?></p>
          <?php endif; ?>
          <?php if($mensaje): ?>
               <p style="color: red; background-color: #f8d7da; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb;">⚠️ <?php echo htmlspecialchars($mensaje); ?></p>
          <?php endif; ?>

          <!-- FORMULARIO RÁPIDO: CARGAR NUEVO VIDEO -->
          <div style="background-color: #eaf1f1; border: 1px solid #ccdddd; padding: 20px; margin-bottom: 30px;">
              <strong style="color: #2F4F4F; font-size:15px; display:block; margin-bottom:12px;">🎥 Adjuntar y Publicar Nueva Video-Lección</strong>
              <form action="gestionar_lecciones.php?capitulo_id=<?php echo urlencode($capitulo_id); ?>" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                  
                  <div>
                      <label style="font-size:12px; font-weight:bold; color:#444;">Título de la Clase:</label>
                      <input type="text" name="titulo_video" class="form-input" placeholder="Ej: Fundamentos teóricos: ¿Qué es una Base de Datos?" required>
                  </div>
                  
                  <div>
                      <label style="font-size:12px; font-weight:bold; color:#444;">URL Web (YouTube / Vimeo / Enlace directo mp4):</label>
                      <input type="url" name="url_video" class="form-input" placeholder="https://www.youtube.com/watch?v=XXX_XXXX" required>
                  </div>
                  
                  <button type="submit" class="btn-green" style="background:#2F4F4F; border-color:#1c3030; width:180px; align-self:flex-end;">▶ Disparar Link al E-learning</button>
              </form>
          </div>

          <!-- MATRIZ DE LECCIONES ACTUALES -->
          <h3 style="font-family: var(--font-title); color: #333; margin-bottom: 15px;">Listado de Clases:</h3>
          <?php if(count($lecciones) === 0): ?>
              <p style="text-align:center; padding: 20px; color: #777; border:1px dashed #ccc;">Esta sección está vacía. Suelta tu primer video arriba.</p>
          <?php else: ?>
              <ul style="list-style:none; padding:0; margin:0;">
                  <?php foreach($lecciones as $lec): ?>
                      <li style="border-bottom:1px solid #eee; padding:12px 5px; display:flex; justify-content:space-between; align-items:center;">
                          <div style="display:flex; align-items:center; gap:10px;">
                              <span style="font-size:20px;">📺</span>
                              <div>
                                  <strong style="color:#003366; font-size:14px;"><?php echo htmlspecialchars($lec['titulo']); ?></strong>
                                  <br/>
                                  <a href="<?php echo htmlspecialchars($lec['url_video_embebido']); ?>" target="_blank" style="font-size:11px; color:#397d34; font-family:monospace;"><?php echo htmlspecialchars($lec['url_video_embebido']); ?></a>
                              </div>
                          </div>
                          
                          <a href="eliminar_leccion.php?id=<?php echo $lec['id']; ?>&retorno=<?php echo $capitulo_id; ?>" style="color:#dc3545; text-decoration:none; font-size:12px; font-weight:bold;" onclick="return confirm('¿Quitar video del temario?');">🗑️ Borrar</a>
                      </li>
                  <?php endforeach; ?>
              </ul>
          <?php endif; ?>

          <div style="margin-top:35px; border-top:1px dotted #ccc; padding-top:15px;">
              <a href="gestionar_capitulos.php?curso_id=<?php echo $contexto['curso_id']; ?>" style="color:#555; text-decoration:underline;">← Regresar al Gestor de Módulos (Nivel Superior)</a>
          </div>

        </article>
      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>
