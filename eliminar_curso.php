<?php
session_start();
// Ciberseguridad Restrictiva
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
require_once 'config/database.php';

$id = $_GET['id'] ?? null;
if ($id) {
    try {
        // Obtenemos la fotocelda física antes de arrasar los registros
        $stmtImg = $db->prepare("SELECT portada FROM cursos WHERE id = :id AND profesor_id = :prof");
        $stmtImg->execute(['id' => $id, 'prof' => $_SESSION['usuario_id']]);
        $curso = $stmtImg->fetch();

        // Gracias al majestuoso ON DELETE CASCADE de MySQL, matar este registro matará sus videos mágicamente
        $stmt = $db->prepare("DELETE FROM cursos WHERE id = :id AND profesor_id = :prof");
        $stmt->execute(['id' => $id, 'prof' => $_SESSION['usuario_id']]);

        // Prevención de Basura Fósil
        if ($stmt->rowCount() > 0 && $curso && !empty($curso['portada']) && file_exists($curso['portada'])) {
            unlink($curso['portada']);
        }
    } catch(Exception $e) { }
}
header("Location: gestionar_cursos.php?mensaje=Plan+de+aula+virtual+destruido+correctamente");
exit;
?>
