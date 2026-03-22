<?php 
session_start();
// Validación Severa Middleware RBAC
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
include_once 'includes/header.php'; 
require_once 'config/database.php';

$mensaje_feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    
    // Rutinas Físicas de Subida Fotográfica Nivel Dios
    $ruta_final_imagen = null;
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] === UPLOAD_ERR_OK) { 
        $archivo_temporal = $_FILES['portada']['tmp_name'];
        $nombre_original = strtolower($_FILES['portada']['name']);
        $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($extension, $extensionesPermitidas)) {
            $nombre_encriptado = uniqid('curso_miniatura_') . '.' . $extension;
            $carpeta_destino = 'assets/img/uploads/';
            if (!is_dir($carpeta_destino)) mkdir($carpeta_destino, 0755, true);
            $ruta_final_imagen = $carpeta_destino . $nombre_encriptado;
            
            move_uploaded_file($archivo_temporal, $ruta_final_imagen);
        } else {
            $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Error Básico: Sube únicamente jpg, png o webp.</p>';
            $titulo = ''; // Trigger Error State
        }
    }

    if (empty($titulo) || empty($descripcion)) {
        if(!$mensaje_feedback) $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Alerta: Nombre de curso y Descripción son mandatorios.</p>';
    } else {
        try {
            // Guardamos todo el curso anclándolo al profesor legítimo y forzando la ruta gráfica local 
            $sql = "INSERT INTO cursos (titulo, descripcion, portada, profesor_id) 
                    VALUES (:titulo, :descripcion, :portada, :profesor_id)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'portada' => $ruta_final_imagen,
                'profesor_id' => $_SESSION['usuario_id']
            ]);
            header('Location: gestionar_cursos.php?mensaje=Curso+inicializado+exitosamente.+Ahora+comienza+a+subirle+lecciones.');
            exit;
        } catch (Exception $e) {
            $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Error Interno SQL: ' . $e->getMessage() . '</p>';
        }
    }
}
?>

  <?php include_once 'includes/navbar.php'; ?>
  <div class="page-wrapper">
    <div class="layout-container">
      <?php include_once 'includes/sidebar.php'; ?>
      
      <main class="main-content">
        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">🎓 Sembrar Nuevo Curso</h2>
          
          <?php if($mensaje_feedback) echo $mensaje_feedback; ?>
          
          <form action="crear_curso.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 18px; margin-top: 20px;">
            <div class="form-group">
                <label for="titulo" style="font-weight: bold; display: block; font-size: 12px; color: var(--text-body);">Título Oficial del Curso:</label>
                <input type="text" id="titulo" name="titulo" class="form-input" style="width: 100%; padding: 10px;" placeholder="Ej: Master Completo en React JS Profesional" required />
            </div>
            
            <div class="form-group" style="padding: 10px; border: 1px dashed var(--border-subtle); background: var(--bg-page-body);">
                <label for="portada" style="font-weight: bold; display: block; color: var(--color-primary); font-size: 12px;">Miniatura Destacada (PNG O JPG):</label>
                <input type="file" id="portada" name="portada" class="form-input" accept="image/png, image/jpeg, image/webp" style="padding: 10px; background: #fff;" />
                <span style="font-size:10px; color:#666; display:block; margin-top:4px;">Nota: Esta será la fotografía grande que compren los alumnos en la tienda C.R.E.A.</span>
            </div>

            <div class="form-group">
                <label for="descripcion" style="font-weight: bold; display: block; font-size: 12px; color: var(--text-body);">Descripción Breve de Venta / Aprende:</label>
                <textarea id="descripcion" name="descripcion" class="form-input" style="width: 100%; padding: 10px; min-height: 120px;" required></textarea>
            </div>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:5px; border-top: 1px dotted var(--border-subtle); padding-top: 15px;">
                <a href="gestionar_cursos.php" style="color:var(--color-secondary-accent); font-size:12px; text-decoration: underline;">← Abortar operación</a>
                <button type="submit" class="btn-green" style="font-size: 14px; padding: 10px 18px; text-transform: uppercase;">💾 Generar Curso en Nube</button>
            </div>
          </form>

        </article>
      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>
