<?php 
// 1. Incluimos cabeceras
include_once 'includes/header.php'; 
require_once 'config/database.php';

$limite_por_pagina = 4;
$pagina_actual = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $limite_por_pagina;

try {
    $totalRegistrosBD = $db->query("SELECT COUNT(*) FROM noticias")->fetchColumn();
    $paginasTotales = ceil($totalRegistrosBD / $limite_por_pagina);

    $queryFront = "SELECT n.*, u.nombre_usuario FROM noticias n LEFT JOIN usuarios u ON n.autor_id = u.id WHERE n.categoria_id = 1 ORDER BY n.fecha DESC LIMIT :limit OFFSET :offset";
    $stmtFront = $db->prepare($queryFront);
    $stmtFront->bindValue(':limit', $limite_por_pagina, PDO::PARAM_INT);
    $stmtFront->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmtFront->execute();
    $noticiasFront = $stmtFront->fetchAll();

    $queryBack = "SELECT n.*, u.nombre_usuario FROM noticias n LEFT JOIN usuarios u ON n.autor_id = u.id WHERE n.categoria_id = 2 ORDER BY n.fecha DESC LIMIT :limit OFFSET :offset";
    $stmtBack = $db->prepare($queryBack);
    $stmtBack->bindValue(':limit', $limite_por_pagina, PDO::PARAM_INT);
    $stmtBack->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmtBack->execute();
    $noticiasBack = $stmtBack->fetchAll();

    $queryInst = "SELECT n.*, u.nombre_usuario FROM noticias n LEFT JOIN usuarios u ON n.autor_id = u.id WHERE n.categoria_id = 3 ORDER BY n.fecha DESC LIMIT :limit OFFSET :offset";
    $stmtInst = $db->prepare($queryInst);
    $stmtInst->bindValue(':limit', $limite_por_pagina, PDO::PARAM_INT);
    $stmtInst->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmtInst->execute();
    $noticiasInst = $stmtInst->fetchAll();

} catch(Exception $e) {   
    die("Error en base de datos: " . $e->getMessage());
}
?>

  <?php include_once 'includes/navbar.php'; ?>
  <div class="page-wrapper">
    <div class="layout-container">
      <?php include_once 'includes/sidebar.php'; ?>

      <main class="main-content">
        <!-- BLOQUE: FRONT END -->
        <article class="content-card premium-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Noticias de Front-end</h2>
          <ul class="news-list">
            <?php foreach($noticiasFront as $noticia): ?>
            <li class="news-item premium-item">
              <!-- SOLUCIÓN AL SOLAPAMIENTO: 
                   Eliminamos la vieja clase rígida '.news-icon' y creamos `.news-thumbnail` 
                   que le exige al Flexbox reservar 60px reales de la pantalla. -->
              <div class="news-thumbnail">
                  <?php if(!empty($noticia['imagen'])): ?>
                      <img src="<?php echo htmlspecialchars($noticia['imagen']); ?>" alt="Portada">
                  <?php else: ?>
                      <span class="news-thumbnail-placeholder">📄</span>
                  <?php endif; ?>
              </div>
              <div class="news-body">
                <p><a href="#" class="news-link"><?php echo htmlspecialchars($noticia['titulo']); ?></a> 
                   <span class="news-text"><?php echo htmlspecialchars($noticia['contenido']); ?></span></p>
                <span class="news-meta">[<?php echo date('d-m-Y', strtotime($noticia['fecha'])); ?>, <?php echo htmlspecialchars($noticia['nombre_usuario'] ?? 'Anónimo'); ?>]</span>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </article>

        <!-- BLOQUE: BACK END -->
        <article class="content-card premium-card">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Noticias de Back-end</h2>
          <ul class="news-list">
            <?php foreach($noticiasBack as $noticia): ?>
            <li class="news-item premium-item">
              <div class="news-thumbnail">
                  <?php if(!empty($noticia['imagen'])): ?>
                      <img src="<?php echo htmlspecialchars($noticia['imagen']); ?>" alt="Portada">
                  <?php else: ?>
                      <span class="news-thumbnail-placeholder">💻</span>
                  <?php endif; ?>
              </div>
              <div class="news-body">
                <p><a href="#" class="news-link"><?php echo htmlspecialchars($noticia['titulo']); ?></a> 
                   <span class="news-text"><?php echo htmlspecialchars($noticia['contenido']); ?></span></p>
                <span class="news-meta">[<?php echo date('d-m-Y', strtotime($noticia['fecha'])); ?>, <?php echo htmlspecialchars($noticia['nombre_usuario'] ?? 'Anónimo'); ?>]</span>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </article>
        
        <!-- BLOQUE: INSTRUCTOR -->
        <article class="content-card premium-card" style="margin-bottom: 20px;">
          <div class="tape tape-left"></div>
          <div class="tape tape-right"></div>
          <h2 class="section-title">Noticias del Instructor</h2>
          <ul class="news-list">
             <?php foreach($noticiasInst as $noticia): ?>
             <li class="news-item premium-item">
              <div class="news-thumbnail">
                  <?php if(!empty($noticia['imagen'])): ?>
                      <img src="<?php echo htmlspecialchars($noticia['imagen']); ?>" alt="Portada">
                  <?php else: ?>
                      <span class="news-thumbnail-placeholder">🎓</span>
                  <?php endif; ?>
              </div>
              <div class="news-body">
                <p><a href="#" class="news-link"><?php echo htmlspecialchars($noticia['titulo']); ?></a> 
                   <span class="news-text"><?php echo htmlspecialchars($noticia['contenido']); ?></span></p>
                <span class="news-meta">[<?php echo date('d-m-Y', strtotime($noticia['fecha'])); ?>, <?php echo htmlspecialchars($noticia['nombre_usuario'] ?? 'Anónimo'); ?>]</span>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </article>

        <!-- PAGINACIÓN PREMIUM UX -->
        <?php if($paginasTotales > 1): ?>
        <div class="pagination-container">
            <?php for($i=1; $i<=$paginasTotales; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="pagination-btn <?php echo ($i === $pagina_actual) ? 'active' : ''; ?>">
                    Página <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

      </main>
    </div>
  </div>
  <?php include_once 'includes/footer.php'; ?>
