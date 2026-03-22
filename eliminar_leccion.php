<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
require_once 'config/database.php';

$lec_id = $_GET['id'] ?? null;
$return_idx = $_GET['retorno'] ?? null;

if ($lec_id && $return_idx) {
    try {
        // SEGURIDAD MÁXIMA (HACK PREVENTION): 
        // INNER JOIN infernal para asegurar que la maldita lección pertenece a un capítulo, DE un curso, DE este profesor activo exacto.
        $sql = "DELETE lec FROM lecciones_video lec 
                INNER JOIN capitulos cap ON lec.capitulo_id = cap.id
                INNER JOIN cursos c ON cap.curso_id = c.id 
                WHERE lec.id = :lec_id AND c.profesor_id = :prof_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'lec_id' => $lec_id,
            'prof_id' => $_SESSION['usuario_id']
        ]);
        
    } catch(Exception $e) {}
}

header("Location: gestionar_lecciones.php?capitulo_id=$return_idx&mensaje=Video+eliminado+del+temario");
exit;
?>
