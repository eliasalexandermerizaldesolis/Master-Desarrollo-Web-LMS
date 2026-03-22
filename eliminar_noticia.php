<?php
/**
 * === C.R.U.D. -> La 'D' de Delete (Borrar) ===
 * ARCHIVO TRANSPARENTE
 */
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';
$noticia_id = $_GET['id'] ?? null;

if ($noticia_id) {
    try {
        // MAGIA NIVEL DIOS (Ecología de Servidores):
        // Rescatar la imagen primero para borrarla de nuestra carpeta `assets/img/uploads` antes de borrar el dato SQL.
        $stmtImg = $db->prepare("SELECT imagen FROM noticias WHERE id = :id AND autor_id = :autor");
        $stmtImg->execute(['id' => $noticia_id, 'autor' => $_SESSION['usuario_id']]);
        $victima = $stmtImg->fetch();

        // Ejecutamos sentencia DELETE limpia y segura
        $sql = "DELETE FROM noticias WHERE id = :id AND autor_id = :autor";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'id' => $noticia_id,
            'autor' => $_SESSION['usuario_id']
        ]);

        // Si MySQL eliminó con éxito, borramos lo físico (Evita acumulación de gigabytes de basura en Hosting)
        if ($stmt->rowCount() > 0 && $victima && !empty($victima['imagen']) && file_exists($victima['imagen'])) {
            unlink($victima['imagen']);
        }
        
    } catch (Exception $e) {
        die("Error fulminante intentando borrar la base: " . $e->getMessage());
    }
}

// Redirección rebotada al Menú inmediatamente 
header("Location: panel_noticias.php?mensaje=Noticia+y+sus+archivos+borrados+definitivamente");
exit;
?>


