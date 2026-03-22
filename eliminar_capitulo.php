<?php
session_start();
// CANDADO MIDDLEWARE
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    header('Location: index.php'); exit;
}
require_once 'config/database.php';

$cap_id = $_GET['id'] ?? null;
$curso_idx = $_GET['curso'] ?? null;

if ($cap_id && $curso_idx) {
    try {
        // SEGURIDAD AVANZADA: 
        // Solo puedes borrar esta sección, SI esa sección pertenece a un curso TUYO.
        $sql = "DELETE cap FROM capitulos cap 
                INNER JOIN cursos c ON cap.curso_id = c.id 
                WHERE cap.id = :cap_id AND c.profesor_id = :prof_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'cap_id' => $cap_id,
            'prof_id' => $_SESSION['usuario_id']
        ]);
        
    } catch(Exception $e) {}
}

header("Location: gestionar_capitulos.php?curso_id=$curso_idx&mensaje=Capitulo+removido");
exit;
?>
