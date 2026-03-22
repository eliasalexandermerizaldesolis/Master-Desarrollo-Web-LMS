<?php
// Middleware Preventivo: Solo arranca sesión si no hay una inicializada previamente en el motor PHP 
// (Esto elimina los famosos Warnings/Notices de doble inicialización).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inicio — Master en CSS</title>
  
  <!-- FAVICON (Icono de la Pestaña del Navegador) -->
  <link rel="icon" href="assets/img/logo.png" type="image/png">

  <!-- UI UPDATE: Google Fonts 'Inter' Premium -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- 
    MODULARIZACIÓN PHP (assets):
    Ahora los estilos se encuentran dentro de assets/css/.
    Forzamos Caché Version 6 (?v=6) para Logo Grande y Favicon.
  -->
  <link rel="stylesheet" href="assets/css/styles.css?v=6" />
</head>

<body>

  <!-- ===================== HEADER ===================== -->
  <header class="site-header">
    <div class="header-inner">
      <!-- 
        MODULARIZACIÓN PHP (assets):
        La imagen está ahora en assets/img/
      -->
      <img src="assets/img/logo.png" alt="Logo Master en CSS" class="site-logo" />
      <a href="index.php" class="inherits-link-logo">
        <h1 class="site-title">Master en CSS Avanzado</h1>
      </a>
    </div>
  </header>
