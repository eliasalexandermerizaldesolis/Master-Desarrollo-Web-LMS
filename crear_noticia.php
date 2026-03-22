<?php 
// 1. Cargamos configuración general, lo cual automáticamente hace session_start()
include_once 'includes/header.php'; 

// 2. SEGURIDAD: Evitar intrusos anónimos
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); 
    exit;
}

require_once 'config/database.php';
$mensaje_feedback = '';

// 3. RECIBIR DATOS DEL FORMULARIO Y RECIBIR ARCHIVOS BINARIOS (IMÁGENES)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $categoria_id = trim($_POST['categoria_id'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    
    // --- NUEVO FASE 2: MANEJO SEGURO DE ARCHIVOS (IMÁGENES) ---
    // $_FILES contiene lo que enviamos únicamente porque en el HTML pusimos "enctype='multipart/form-data'"
    $ruta_final_imagen = null;

    // UPLOAD_ERR_OK = El archivo vino directo de la compu del usuario hasta nuestra memoria RAM temporal sin corromperse.
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) { 
        $archivo_temporal = $_FILES['imagen']['tmp_name'];
        $nombre_original = strtolower($_FILES['imagen']['name']);
        
        // CIBERSEGURIDAD LIGERA: Extraemos la extensión real y bloqueamos PDFs, EXEs o Pytscripts.
        $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($extension, $extensionesPermitidas)) {
            // Renombramos la imagen con un código random matemáticamente único (uniqid)
            // Si dos usuarios suben 'foto.jpg', una sobreescribiría a la otra si no hiciéramos esto.
            $nombre_encriptado = uniqid('foto_') . '.' . $extension;
            $carpeta_destino = 'assets/img/uploads/';
            
            // Si PHP detecta que la carpeta no existe, la crea con permisos estándar (0755)
            if (!is_dir($carpeta_destino)) {
                mkdir($carpeta_destino, 0755, true);
            }
            
            $ruta_final_imagen = $carpeta_destino . $nombre_encriptado;
            // MAGIA INTERMEDIA: Movemos la foto de la memoria profunda de XAMPP, a nuestra carpeta física permanente
            move_uploaded_file($archivo_temporal, $ruta_final_imagen);
            
        } else {
            $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Error: Archivo malicioso. Solo se aceptan extensiones fotográficas (JPG, WEBp, PNG).</p>';
            $titulo = ''; // Lógica trampa: Borramos una variable para que no avance al Insert SQL.
        }
    }

    // 4. Inserción Blindada
    if (empty($titulo) || empty($categoria_id) || empty($contenido)) {
        if(!$mensaje_feedback) $mensaje_feedback = '<p style="color:red; background:#f8d7da; padding:10px;">Llena todos los campos oblígatorios.</p>';
    } else {
        try {
            // AHORA inyectaremos una variable número 5: la ruta de nuestra imagen.
            $sql = "INSERT INTO noticias (titulo, contenido, categoria_id, autor_id, imagen) 
                    VALUES (:titulo, :contenido, :categoria, :autor, :imagen)";
                    
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'titulo' => $titulo,
                'contenido' => $contenido,
                'categoria' => $categoria_id,
                'autor' => $_SESSION['usuario_id'],
                // NOTA MYSQL: Si no adjuntó archivo, valdrá 'null'. Le dijimos a la base de datos que está bien con 'NULL AFTER contenido'
                'imagen' => $ruta_final_imagen 
            ]);
            
            $mensaje_feedback = '<p style="color: #155724; background-color: #d4edda; padding: 10px;">✅ ¡Artículo fotográfico publicado al instante! <a href="index.php">Ir a verlo</a></p>';
        } catch (Exception $e) {
            $mensaje_feedback = '<p style="color: #721c24; background-color: #f8d7da; padding: 10px;">Error interno SQL de subida fotográfica: ' . $e->getMessage() . '</p>';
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
          <h2 class="section-title">Añadir Nueva Publicación</h2>
          
          <?php if($mensaje_feedback) echo $mensaje_feedback; ?>
          
          <!-- ATENCIÓN ABSOLUTA AL ENCTYPE: Si tu form olvida el atributo multipart, las fotos se romperán a nivel navegador 
          antes siquiera de enviárselas a PHP. -->
          <form action="crear_noticia.php" method="POST" enctype="multipart/form-data" id="formNuevaNoticia" style="display: flex; flex-direction: column; gap: 18px; margin-top: 20px;">
            
            <div class="form-group">
                <label for="titulo" style="font-size: 14px; font-weight: bold; display: block;">Título del Artículo:</label>
                <input type="text" id="titulo" name="titulo" class="form-input" style="width: 100%; padding: 10px;" required />
            </div>

            <div class="form-group">
                <label for="imagen" style="font-size: 14px; font-weight: bold; display: block; color: var(--color-primary);">Portada del Artículo (Opcional):</label>
                <!-- Atributo DOM 'accept' sugiere visualmente al usuario qué archivos subir sin necesidad de JS extra -->
                <input type="file" id="imagen" name="imagen" class="form-input" accept="image/png, image/jpeg, image/webp" style="padding: 10px; background: #fff;" />
                <span style="font-size:11px; color:#666;">Formatos validos: png, webp, jpg (Evitaremos scripts PHP camuflados).</span>
            </div>
            
            <div class="form-group">
                <label for="categoria" style="font-size: 14px; font-weight: bold; display: block;">Categoría:</label>
                <select id="categoria" name="categoria_id" class="form-input" style="width: 100%; padding: 10px;" required>
                    <option value="" disabled selected>-- Elige a qué sección pertenece --</option>
                    <option value="1">Noticias de Front-end</option>
                    <option value="2">Noticias de Back-end</option>
                    <option value="3">Noticias del Instructor</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="contenido" style="font-size: 14px; font-weight: bold; display: block;">Redacta el contenido:</label>
                <textarea id="contenido" name="contenido" class="form-input" style="width: 100%; padding: 10px; min-height: 160px;" required></textarea>
            </div>
            
            <button type="submit" class="btn-green" style="font-size: 15px; padding: 12px; margin-top: 5px;">☁️ Subir Plataforma</button>

          </form>
        </article>
      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>


