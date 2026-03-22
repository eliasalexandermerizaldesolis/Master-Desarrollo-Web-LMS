<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php'); exit;
}
require_once 'config/database.php';

$curso_id = $_GET['curso_id'] ?? null;
if (!$curso_id) die("Este curso no existe.");

// 1. OBTENER METADATA DEL CURSO
$stmtCur = $db->prepare("SELECT * FROM cursos WHERE id = :id");
$stmtCur->execute(['id' => $curso_id]);
$cursoInfo = $stmtCur->fetch();
if (!$cursoInfo) die("Operación Ilegal. Curso desvanecido.");

// 2. OBTENER MALLA CURRICULAR Y ORDEN EXACTO
$stmtMod = $db->prepare("SELECT * FROM capitulos WHERE curso_id = :id ORDER BY orden_posicion ASC");
$stmtMod->execute(['id' => $curso_id]);
$modulos = $stmtMod->fetchAll();

// 3. RECUPERAR TODAS LAS LECCIONES EXISTENTES EN LA BASE DE DATOS PARA ESTE ESPECÍFICO CURSO
$stmtLecs = $db->prepare("SELECT lv.* FROM lecciones_video lv 
                          INNER JOIN capitulos c ON lv.capitulo_id = c.id 
                          WHERE c.curso_id = :cid ORDER BY lv.id ASC");
$stmtLecs->execute(['cid' => $curso_id]);
$leccionesGlobales = $stmtLecs->fetchAll();

// 4. LÓGICA DE DETECCIÓN Y PARSEO DE URLS EXTERNAS
$leccion_activa_id = $_GET['leccion_id'] ?? ($leccionesGlobales[0]['id'] ?? null);

$videoUrl = '';
$tituloVideoActivo = 'Módulo Explicativo';

foreach($leccionesGlobales as $lec){
    if ($lec['id'] == $leccion_activa_id) {
        $videoUrl = $lec['url_video_embebido'];
        $tituloVideoActivo = $lec['titulo'];
        break;
    }
}

// Micro-Servicio Parser Interno: Modifica URLs nativas de youtube crudas a iframes legítimos.
function convertirIframeSeguro($url) {
    if (strpos($url, 'youtube.com/watch?v=') !== false) {
        $partes = explode('watch?v=', $url);
        $idBase = substr($partes[1], 0, 11); // El algoritmo de ID de yt es siempre de 11 char
        return 'https://www.youtube.com/embed/' . $idBase;
    } elseif (strpos($url, 'youtu.be/') !== false) {
        $partes = explode('youtu.be/', $url);
        $idBase = substr($partes[1], 0, 11);
        return 'https://www.youtube.com/embed/' . $idBase;
    }
    return $url; // Fallback VIMEO u otro origen validado
}
$iframeURLFinal = convertirIframeSeguro($videoUrl);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cine Privado - <?php echo htmlspecialchars($cursoInfo['titulo']); ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body { background-color: #121212; color: #fff; margin: 0; font-family: 'Inter', sans-serif; overflow: hidden; }
    .top-bar { display:flex; justify-content:space-between; align-items:center; background:#000; padding:15px 30px; border-bottom:1px solid #333; }
    .layout { display:flex; height: calc(100vh - 61px); }
    .video-zone { flex: 1; padding: 3% 5%; display:flex; flex-direction:column; background: linear-gradient(to bottom, #1a1a1a, #0a0a0a); overflow-y:auto; }
    .playlist-zone { width: 350px; background:#1c1c1c; border-left:1px solid #2a2a2a; display:flex; flex-direction:column;}
    
    /* 📱 DISEÑO RESPONSIVE (MÓVILES) */
    @media (max-width: 850px) {
        body { overflow: auto; } /* Reactivamos el scroll completo en el celular */
        .layout { flex-direction: column; height: auto; }
        .video-zone { padding: 15px; }
        .playlist-zone { width: 100%; border-left: none; border-top: 1px solid #333; padding-bottom: 40px; }
        .top-bar { padding: 15px; flex-direction: column; gap: 15px; text-align: center; }
        h2 { font-size: 20px !important; }
    }
  </style>
</head>
<body>

  <!-- BARRA DE CINE SUPERIOR -->
  <header class="top-bar">
      <div>
          <span style="color:#555; font-size:11px; text-transform:uppercase;">Masterclass Activa</span>
          <h1 style="margin:0; font-size:18px; color:#e0e0e0;"><?php echo htmlspecialchars($cursoInfo['titulo']); ?></h1>
      </div>
      <!-- Return Point -->
      <a href="aula_virtual.php" style="color:var(--color-primary-light, #b2cf67); font-weight:bold; font-size:13px; text-decoration:none;">X Cerrar Reproductor</a>
  </header>

  <!-- MATRIZ DE APRENDIZAJE LATERAL -->
  <div class="layout">
      <!-- PANEL VIDEO -->
      <div class="video-zone">
          <h2 style="margin-top:0; font-weight:800; font-size:26px; color:#f1f1f1;"><?php echo htmlspecialchars($tituloVideoActivo); ?></h2>
          
          <?php if($iframeURLFinal): ?>
              <div style="width: 100%; max-width: 1000px; aspect-ratio: 16/9; background:#000; box-shadow: 0 10px 30px rgba(0,0,0,0.8); margin: 20px 0; border:1px solid #333;">
                  <iframe src="<?php echo htmlspecialchars($iframeURLFinal); ?>" style="width:100%; height:100%; border:none;" allowfullscreen></iframe>
              </div>
          <?php else: ?>
              <div style="flex:1; display:flex; align-items:center; justify-content:center; color:#555; background:#0a0a0a; border:1px dashed #333; margin-top:20px;">
                  El profesor aún no ha cargado material multimedia válido.
              </div>
          <?php endif; ?>
      </div>

      <!-- PANEL LATERAL SCROLLABLE (TEMARIO) -->
      <div class="playlist-zone">
          <div style="padding:20px; text-transform:uppercase; font-size:12px; font-weight:bold; letter-spacing:1px; background:#111; border-bottom:1px solid #333;">Temario Curricular</div>
          <div style="overflow-y:auto; flex:1;">
              
              <?php foreach($modulos as $mod): ?>
                  <!-- CABECERA MODULO -->
                  <div style="padding:15px 20px 5px; color:#666; font-size:11px; font-weight:800; text-transform:uppercase;">
                      <?php echo htmlspecialchars($mod['titulo']); ?>
                  </div>
                  <ul style="list-style:none; padding:0; margin:0;">
                      
                      <!-- LOOP DE LECCIONES DENTRO DEL MÓDULO (Lógica condicional) -->
                      <?php foreach($leccionesGlobales as $lec): ?>
                          <?php if($lec['capitulo_id'] == $mod['id']): ?>
                              <?php $isActiva = ($lec['id'] == $leccion_activa_id); ?>
                              
                              <li style="border-bottom:1px solid #222;">
                                  <a href="reproductor.php?curso_id=<?php echo $curso_id; ?>&leccion_id=<?php echo $lec['id']; ?>" 
                                     style="
                                        display: flex; gap:10px; padding: 12px 20px; text-decoration: none; font-size:13px;
                                        color: <?php echo $isActiva ? '#fff' : '#aaa'; ?>; 
                                        background-color: <?php echo $isActiva ? '#252525' : 'transparent'; ?>;
                                        border-left: <?php echo $isActiva ? '4px solid #b2cf67' : '4px solid transparent'; ?>;
                                        transition: background 0.2s;
                                     "
                                     onmouseover="this.style.background='#222'" 
                                     onmouseout="this.style.background='<?php echo $isActiva ? '#252525' : 'transparent'; ?>'">
                                      
                                      <span style="color:<?php echo $isActiva ? '#b2cf67' : '#555'; ?>;">▶</span> 
                                      <span style="line-height:1.4;"><?php echo htmlspecialchars($lec['titulo']); ?></span>
                                  </a>
                              </li>

                          <?php endif; ?>
                      <?php endforeach; ?>

                  </ul>
              <?php endforeach; ?>
              
          </div>
      </div>
  </div>

</body>
</html>
