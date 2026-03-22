<?php
session_start();      // Retoma la sesión actual
session_unset();      // Limpia todas las variables de sesión registradas (como 'usuario_nombre')
session_destroy();    // Destruye la sesión del servidor
header('Location: index.php'); // Redirige al inicio
exit;
?>
