<?php
// MIDDLEWARE: Creado para todos los mortales e inmortales. Tanto alumnos como profesores entran aquí.
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php'); exit;
}
include_once 'includes/header.php';
require_once 'config/database.php';

// Obtener Matrix global de cursos publicados, anclando por Inner Join el nombre del catedrático
$sql = "SELECT c.*, u.nombre_usuario as maestro 
        FROM cursos c 
        INNER JOIN usuarios u ON c.profesor_id = u.id 
        ORDER BY c.fecha_creacion DESC";
$stmt = $db->query($sql);
$cursos_publicos = $stmt->fetchAll();
?>

  <?php include_once 'includes/navbar.php'; ?>
  <div class="page-wrapper">
    <div class="layout-container">
      <?php include_once 'includes/sidebar.php'; ?>
      
      <main class="main-content">
        <article class="content-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          
          <h2 class="section-title">🎓 Catálogo Oficial de Cursos (Para Alumnos)</h2>
          <p style="color:#666; font-size:14px; margin-bottom: 25px;">Selecciona el material impartido por los profesores y comienza tu aprendizaje ahora mismo.</p>

          <?php if(count($cursos_publicos) === 0): ?>
              <p style="text-align:center; padding: 40px; color: #999; border: 1px dashed #ccc;">El colegio está cerrado momentáneamente. No hay cursos generados.</p>
          <?php else: ?>
              
              <!-- GRID SYSTEM AVANZADO E INMERSIVO -->
              <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px;">
                  <?php foreach($cursos_publicos as $curso): ?>
                      <div style="border: 1px solid var(--border-subtle); display:flex; flex-direction:column; background: #fff; box-shadow:0 2px 4px rgba(0,0,0,0.05); transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                          
                          <div style="width:100%; aspect-ratio:16/9; background:#eee; position:relative;">
                               <?php if(!empty($curso['portada'])): ?>
                                    <img src="<?php echo htmlspecialchars($curso['portada']); ?>" style="width:100%; height:100%; object-fit:cover;">
                               <?php else: ?>
                                    <p style="text-align:center; padding-top:25%; color:#999; font-size:12px; margin:0;">Foto no disponible</p>
                               <?php endif; ?>
                               <!-- Badge flotante -->
                               <div style="position:absolute; bottom:10px; right:10px; background:rgba(0,0,0,0.7); color:#fff; font-size:10px; padding:3px 8px; border-radius:3px;">Por: <?php echo htmlspecialchars($curso['maestro']); ?></div>
                          </div>

                          <div style="padding: 15px; display:flex; flex-direction:column; flex:1;">
                              <h3 style="margin:0 0 8px 0; color:var(--color-primary); font-size:16px; min-height:38px;"><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                              <p style="font-size:12px; color:#666; line-height:1.5; margin:0 0 15px 0; flex:1;">
                                  <?php echo htmlspecialchars(substr($curso['descripcion'], 0, 110)) . '...'; ?>
                              </p>
                              <a href="reproductor.php?curso_id=<?php echo $curso['id']; ?>" style="display:block; text-align:center; background:var(--color-primary); color:white; padding:10px; text-decoration:none; font-weight:bold; font-size:13px; transition:0.2s;" onmouseover="this.style.background='var(--color-primary-light)'; this.style.color='#000';" onmouseout="this.style.background='var(--color-primary)'; this.style.color='#fff';">
                                  ▶ Iniciar Curso
                              </a>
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
