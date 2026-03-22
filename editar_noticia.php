<?php
// === C.R.U.D. -> La 'U' de Update (Actualizar) ===
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php');
    exit;
}

include_once 'includes/header.php';
require_once 'config/database.php';

$mensaje_feedback = '';
$noticia_id = $_GET['id'] ?? null;
if (!$noticia_id) die("ERROR: Debes proporcionar un identificador de noticia.");

// BUSCAR LOS DATOS ORIGINALES EN LA BASE DE DATOS
$stmt = $db->prepare("SELECT * FROM noticias WHERE id = :id AND autor_id = :autor");
$stmt->execute(['id' => $noticia_id, 'autor' => $_SESSION['usuario_id']]);
$noticia_original = $stmt->fetch();

if (!$noticia_original) die("ERROR: Esta noticia no existe o no tienes permisos.");

// 3. ACTUALIZAR LOS DATOS (LÓGICA NIVEL DIOS MULTIMEDIA)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_titulo = trim($_POST['titulo'] ?? '');
    $nueva_categoria = trim($_POST['categoria_id'] ?? '');
    $nuevo_contenido = trim($_POST['contenido'] ?? '');
    $orden_eliminar_foto = isset($_POST['eliminar_foto']); // Checkbox "Quiero quitar mi imagen"
    
    if (!empty($nuevo_titulo) && !empty($nueva_categoria) && !empty($nuevo_contenido)) {
        try {
            // Por defecto, conservamos la imagen vieja que ya estaba apuntada en DB.
            $ruta_nueva_imagen = $noticia_original['imagen'];
            
            // ACCIÓN A: El usuario marcó "Eliminar portada actual" manualmente.
            if ($orden_eliminar_foto && !empty($ruta_nueva_imagen)) {
                if (file_exists($ruta_nueva_imagen)) unlink($ruta_nueva_imagen); // Limpieza ecológica SSD
                $ruta_nueva_imagen = null;
            }

            // ACCIÓN B: El usuario sube un archivo nuevo por encima (Sobrescribe)
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                // Destruimos la foto vieja por ecología de servidor si aún no la destruimos por el checkbox
                if (!empty($noticia_original['imagen']) && !$orden_eliminar_foto && file_exists($noticia_original['imagen'])) {
                    unlink($noticia_original['imagen']);
                }
                
                $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                    $ruta_nueva_imagen = 'assets/img/uploads/' . uniqid('foto_mod_') . '.' . $extension;
                    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_nueva_imagen);
                } else {
                    throw new Exception("Extensión de imagen no autorizada.");
                }
            }

            // Comando UPDATE completo inyectando textos e imagen
            $sql = "UPDATE noticias 
                    SET titulo = :titulo, contenido = :contenido, categoria_id = :categoria, imagen = :imagen 
                    WHERE id = :id AND autor_id = :autor";
            $updateStmt = $db->prepare($sql);
            $updateStmt->execute([
                'titulo' => $nuevo_titulo,
                'contenido' => $nuevo_contenido,
                'categoria' => $nueva_categoria,
                'imagen' => $ruta_nueva_imagen,
                'id' => $noticia_id,
                'autor' => $_SESSION['usuario_id']
            ]);
            
            header("Location: panel_noticias.php?mensaje=Articulo+y+portada+actualizados+exitosamente");
            exit;
            
        } catch (Exception $e) {
            $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Error salvando en BD: ' . $e->getMessage() . '</p>';
        }
    } else {
        $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">No dejes los espacios de texto vacíos.</p>';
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
          <h2 class="section-title">Editando (Avanzado): <?php echo htmlspecialchars($noticia_original['titulo']); ?></h2>
          
          <?php if($mensaje_feedback) echo $mensaje_feedback; ?>
          
          <!-- MUY IMPORTANTE ENCTYPE para el Upload -->
          <form action="editar_noticia.php?id=<?php echo urlencode($noticia_id); ?>" method="POST" enctype="multipart/form-data" id="formEdicion" style="display: flex; flex-direction: column; gap: 18px; margin-top: 20px;">
            
            <div class="form-group">
                <label for="titulo" style="font-weight: bold; display: block;">Título del Artículo:</label>
                <input type="text" id="titulo" name="titulo" class="form-input" style="width: 100%; padding: 10px;" value="<?php echo htmlspecialchars($noticia_original['titulo']); ?>" required />
            </div>

            <!-- CONTROLES MULTIMEDIA: El "Nivel Dios" UX -->
            <div class="form-group" style="background:#f9f9f9; padding: 15px; border: 1px dashed #ccc;">
                <label style="font-weight: bold; display: block; color: var(--color-primary); margin-bottom: 8px;">Portada del Artículo:</label>
                
                <?php if(!empty($noticia_original['imagen'])): ?>
                    <div style="display:flex; align-items:center; gap: 15px; margin-bottom: 10px;">
                        <img src="<?php echo htmlspecialchars($noticia_original['imagen']); ?>" style="width:60px; height:60px; object-fit:cover; border-radius:4px; border: 1px solid #ccc;">
                        <label style="font-size:12px; color:#555; cursor:pointer;">
                            <input type="checkbox" name="eliminar_foto" value="1"> Destruir portada visual actual
                        </label>
                    </div>
                <?php endif; ?>
                
                <p style="font-size:12px; margin-bottom:5px;">¿Sustituir por otra? Escoge archivo nuevo (Sobrescribirá la viaja):</p>
                <input type="file" name="imagen" class="form-input" accept="image/png, image/jpeg, image/webp" style="background: #fff;" />
            </div>
            
            <div class="form-group">
                <label for="categoria" style="font-weight: bold; display: block;">Categoría:</label>
                <select id="categoria" name="categoria_id" class="form-input" style="width: 100%; padding: 10px;" required>
                    <option value="1" <?php if($noticia_original['categoria_id'] == 1) echo 'selected'; ?>>Noticias de Front-end</option>
                    <option value="2" <?php if($noticia_original['categoria_id'] == 2) echo 'selected'; ?>>Noticias de Back-end</option>
                    <option value="3" <?php if($noticia_original['categoria_id'] == 3) echo 'selected'; ?>>Noticias del Instructor</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="contenido" style="font-weight: bold; display: block;">Redacta el contenido:</label>
                <textarea id="contenido" name="contenido" class="form-input" style="width: 100%; padding: 10px; min-height: 160px; line-height: 1.5;" required><?php echo htmlspecialchars($noticia_original['contenido']); ?></textarea>
            </div>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                <a href="panel_noticias.php" style="color:#666; text-decoration: underline;">Cancelar y regresar</a>
                <button type="submit" class="btn-green" style="font-size: 15px; padding: 12px;">💾 Guardar Cambios Vitales</button>
            </div>

          </form>
        </article>
      </main>

    </div>
  </div>

  <?php include_once 'includes/footer.php'; ?>


