<?php
session_start();
// CANDADO RBAC: Si no estás logueado o eres simple 'alumno', no entras.
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
include_once 'includes/header.php'; 
require_once 'config/database.php';

// Extraer SÓLO los cursos leales al profesor logueado actualmente
$stmt = $db->prepare("SELECT * FROM cursos WHERE profesor_id = :profesor ORDER BY fecha_creacion DESC");
$stmt->execute(['profesor' => $_SESSION['usuario_id']]);
$cursos = $stmt->fetchAll();
?>
  <?php include_once 'includes/navbar.php'; ?>
  <div class="page-wrapper">
    <div class="layout-container">
      <?php include_once 'includes/sidebar.php'; ?>
      
      <main class="main-content">
        <!-- Tarjeta Estándar Rústica obediente al Retro-Modern Ethos JSON -->
        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          
          <!-- Encabezado en Grid Flex -->
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid var(--color-primary); padding-bottom: 10px;">
              <h2 class="section-title" style="margin:0; border:none; padding:0; text-align:left;">📚 Gestor de Cursos (LMS)</h2>
              <a href="crear_curso.php" class="btn-green" style="text-decoration:none; font-size: 14px; padding: 8px 15px;">➕ Crear Nuevo Curso</a>
          </div>

          <!-- Mensaje Exitoso de Base de datos -->
          <?php if(isset($_GET['mensaje'])): ?>
              <p style="color: #155724; background-color: #d4edda; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 4px;">
                  <?php echo htmlspecialchars($_GET['mensaje']); ?>
              </p>
          <?php endif; ?>

          <?php if(count($cursos) === 0): ?>
              <!-- UI Blank State -->
              <p style="text-align:center; padding: 40px; color: #666; background: var(--bg-page-body); border: 1px dashed var(--border-subtle); display:block;">
                  Aún no has codificado ningún curso interactivo.<br>¡Comienza añadiendo un temario maestro hoy!
              </p>
          <?php else: ?>
              <!-- Diseño de Lista Flexbox 100% Responsivo en lugar de Tabla Rígida -->
              <div style="display: flex; flex-direction: column; gap: 20px; margin-top: 15px;">
                  <?php foreach($cursos as $curso): ?>
                  <div style="display: flex; flex-direction: column; border: 1px solid var(--border-subtle); background: #fff; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                      <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-start;">
                          
                          <!-- Portada -->
                          <div style="flex-shrink: 0; width: 100%; max-width: 140px;">
                              <?php if(!empty($curso['portada'])): ?>
                                  <img src="<?php echo htmlspecialchars($curso['portada']); ?>" style="width: 100%; height: auto; aspect-ratio: 16/9; object-fit: cover; border:1px solid #ddd; padding: 2px; background: #fff;">
                              <?php else: ?>
                                  <div style="width: 100%; aspect-ratio: 16/9; background:#eaeaea; display:flex; align-items:center; justify-content:center; color:#999; border:1px solid #ddd; font-size: 11px;">Sin Portada</div>
                              <?php endif; ?>
                          </div>
                          
                          <!-- Info -->
                          <div style="flex-grow: 1; min-width: 200px;">
                              <strong style="color:var(--color-primary); font-size:20px; margin-bottom:8px; display:block; font-family:var(--font-title); letter-spacing: -0.5px;"><?php echo htmlspecialchars($curso['titulo']); ?></strong>
                              <div style="font-size:13px; color:#555; line-height:1.6; margin: 0; padding-bottom: 12px; border-bottom: 1px dashed #eee;">
                                  <!-- Mostrar descripción con saltos de línea permitiendo textos grandes -->
                                  <?php echo nl2br(htmlspecialchars($curso['descripcion'])); ?>
                              </div>
                              <span style="display:block; margin-top:8px; font-size: 11px; color:#999;">Generado: <?php echo date('d/m/Y', strtotime($curso['fecha_creacion'])); ?></span>
                          </div>
                          
                          <!-- Acciones -->
                          <div style="display:flex; flex-direction:column; gap:10px; justify-content: center; min-width: 160px; flex-shrink: 0;">
                              <a href="gestionar_capitulos.php?curso_id=<?php echo $curso['id']; ?>" class="btn-green" style="text-decoration:none; font-size: 13px; padding: 12px; text-align:center; background: #003366; border-color: #002244;">🎬 Armar Estructura</a>
                              
                              <a href="eliminar_curso.php?id=<?php echo $curso['id']; ?>" style="color: #c13030; text-decoration: none; font-size:12px; font-weight:bold; text-align: center; border: 1px solid #fecaca; padding: 8px; background: #fff5f5; transition: all 0.2s;" onclick="return confirm('ATENCIÓN: Borrar un curso fulmina automáticamente TODOS sus capítulos y enlaces. ¿Proceder?');" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fff5f5'">🗑️ Eliminar Curso</a>
                          </div>
                      </div>
                  </div>
                  <?php endforeach; ?>
              </div>
          <?php endif; ?>
        </article>
      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>
