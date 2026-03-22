<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
include_once 'includes/header.php';
require_once 'config/database.php';

$curso_id = $_GET['curso_id'] ?? null;
if (!$curso_id) die("ERROR: Fallo de Enrutamiento. No se incluyó el ID del curso.");

// SEGURIDAD: Comprobar que este curso realmente sea propiedad del profesor logueado
$stmtCurso = $db->prepare("SELECT * FROM cursos WHERE id = :id AND profesor_id = :prof");
$stmtCurso->execute(['id' => $curso_id, 'prof' => $_SESSION['usuario_id']]);
$curso = $stmtCurso->fetch();

if (!$curso) die("ERROR CRÍTICO: Este curso no existe o no te pertenece. Deteniendo inyección SQL.");

$mensaje = '';

// INSERTAR NUEVO CAPÍTULO AL CURSO ACTIVO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_cap = trim($_POST['titulo_capitulo'] ?? '');
    $orden = (int)($_POST['orden'] ?? 1);
    
    if (!empty($titulo_cap)) {
        try {
            $stmtInsert = $db->prepare("INSERT INTO capitulos (curso_id, titulo, orden_posicion) VALUES (:curso, :tit, :ord)");
            $stmtInsert->execute(['curso' => $curso_id, 'tit' => $titulo_cap, 'ord' => $orden]);
            header("Location: gestionar_capitulos.php?curso_id=$curso_id&mensaje=Capitulo+Guardado+Exitosamente");
            exit;
        } catch(Exception $e) {
            $mensaje = "Error de motor BD: " . $e->getMessage();
        }
    } else {
        $mensaje = "El nombre del módulo no puede estar vacío.";
    }
}

// OBTENER TODOS LOS CAPÍTULOS DE ESTE CURSO ESPECÍFICO
$stmtCaps = $db->prepare("SELECT * FROM capitulos WHERE curso_id = :curso ORDER BY orden_posicion ASC");
$stmtCaps->execute(['curso' => $curso_id]);
$capitulos = $stmtCaps->fetchAll();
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
              <h2 class="section-title" style="margin:0; text-align:left;">Módulos del Curso: <span style="color:#666; font-size:18px;">"<?php echo htmlspecialchars($curso['titulo']); ?>"</span></h2>
          </div>

          <?php if(isset($_GET['mensaje'])): ?>
              <p style="color: #155724; background-color: #d4edda; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 4px;">
                  ✅ <?php echo htmlspecialchars($_GET['mensaje']); ?>
              </p>
          <?php endif; ?>
          <?php if($mensaje): ?>
               <p style="color: red; background-color: #f8d7da; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb; border-radius: 4px;">
                  ⚠️ <?php echo htmlspecialchars($mensaje); ?>
              </p>
          <?php endif; ?>

          <!-- FORMULARIO RÁPIDO: AGREGAR SECCIÓN -->
          <div style="background-color: #f7f7f7; border: 1px solid #ddd; padding: 15px; margin-bottom: 25px;">
              <strong style="color: var(--color-primary); font-size:14px; display:block; margin-bottom:10px;">✚ Crear Nuevo Capítulo o Módulo</strong>
              <form action="gestionar_capitulos.php?curso_id=<?php echo urlencode($curso_id); ?>" method="POST" style="display:flex; gap:10px; align-items: flex-end; flex-wrap:wrap;">
                  <div style="flex:1; min-width: 200px;">
                      <label style="font-size:12px; font-weight:bold; color:#555;">Título de la Sección:</label>
                      <input type="text" name="titulo_capitulo" class="form-input" placeholder="Ej: Sección 1: Introducción Teórica" required>
                  </div>
                  <div style="width: 100px;">
                      <label style="font-size:12px; font-weight:bold; color:#555;">Orden Módulo N°:</label>
                      <input type="number" name="orden" class="form-input" value="<?php echo count($capitulos) + 1; ?>" required>
                  </div>
                  <button type="submit" class="btn-green" style="padding: 8px 20px; font-size:13px; height: 36px; border-radius: 2px;">Cargar</button>
              </form>
          </div>

          <!-- LISTA DE CAPÍTULOS -->
          <?php if(count($capitulos) === 0): ?>
              <p style="text-align:center; padding: 20px; color: #666; font-style:italic;">Aún no añades ningún capítulo de estudio a este curso.</p>
          <?php else: ?>
              <ul style="list-style:none; padding:0; margin:0;">
                  <?php foreach($capitulos as $cap): ?>
                      <li style="border:1px solid #eee; margin-bottom:15px; padding:15px; background:#fff; border-left: 4px solid var(--color-primary);">
                          <div style="display:flex; justify-content:space-between; align-items:center;">
                              <div>
                                  <span style="background:#333; color:#fff; font-size:10px; padding:3px 6px; border-radius:3px; margin-right:8px;">Módulo <?php echo htmlspecialchars($cap['orden_posicion']); ?></span>
                                  <strong style="font-size: 15px; color:#c13030;"><?php echo htmlspecialchars($cap['titulo']); ?></strong>
                              </div>
                              
                              <div style="display:flex; gap:10px; align-items:center;">
                                  <!-- BOTÓN PARA ENTRAR Y SUBIR VIDEOS DE ESTE CAPÍTULO -->
                                  <a href="gestionar_lecciones.php?capitulo_id=<?php echo $cap['id']; ?>" style="text-decoration:none; font-size:12px; font-weight:bold; color:#0056b3; background:#e6f2ff; padding:5px 10px; border:1px solid #b3d7ff;">▶ Agregar / Ver Lecciones</a>
                                  
                                  <a href="eliminar_capitulo.php?id=<?php echo $cap['id']; ?>&curso=<?php echo $curso_id; ?>" style="text-decoration:none; color:red; font-size:13px; margin-left: 10px;" onclick="return confirm('¿Borrar TODO este capítulo y sus videos asociados?');">✖ Eliminar</a>
                              </div>
                          </div>
                      </li>
                  <?php endforeach; ?>
              </ul>
          <?php endif; ?>

          <div style="margin-top:30px; border-top:1px dotted #ccc; padding-top:15px;">
              <a href="gestionar_cursos.php" style="color:#555; text-decoration:underline;">← Regresar al menú de Mis Cursos</a>
          </div>

        </article>
      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>
