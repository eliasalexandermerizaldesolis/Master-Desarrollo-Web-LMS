<?php
/**
 * === API BACKEND PARA FETCH JAVASCRIPT ===
 * EXPLICACIÓN DIDÁCTICA:
 * A diferencia del panel visual, este archivo PHP JAMÁS devuelve HTML para ser leído por una persona.
 * Sólo lo lee JavaScript de computadora a computadora.
 * Su único trabajo es recibir la variable HTTP (POST invisible), ejecutar SQL y responder un pequeño objeto "JSON".
 */

session_start();

// 1. Cabeceras estrictas: Le juramos al navegador que todo nuestro "echo" final estará en formato JSON estructurado.
header('Content-Type: application/json');

// 2. Seguridad de Servidor (Inquebrantable)
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'profesor') {
    http_response_code(401); // 401: Unauthorized HTTP Code
    echo json_encode(['exito' => false, 'mensaje' => 'Ataque evadido: Necesitas iniciar sesión para contactar a esta API.']);
    exit;
}

require_once 'config/database.php';

// 3. Capturamos los datos (Un $_POST convencional sobre el id de la noticia a borrar)
$noticia_id = $_POST['id'] ?? null;

if (!$noticia_id) {
    http_response_code(400); // 400 = Bad Request (Petición defectuosa por campos nulos)
    echo json_encode(['exito' => false, 'mensaje' => 'Error: JS no mandó ningún ID válido para borrar.']);
    exit;
}

try {
    // 4. (NIVEL DIOS) LEEMOS el artículo antes de asesinarlo para saber si nos dejó basura física.
    $sqlImg = "SELECT imagen FROM noticias WHERE id = :id AND autor_id = :autor";
    $stmtImg = $db->prepare($sqlImg);
    $stmtImg->execute(['id' => $noticia_id, 'autor' => $_SESSION['usuario_id']]);
    $rutasMuertas = $stmtImg->fetch();

    // 5. Mantenemos el estándar de oro de ciberseguridad con Prepared Statements y confirmación de dueño (autor_id)
    $sql = "DELETE FROM noticias WHERE id = :id AND autor_id = :autor";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'id' => $noticia_id,
        'autor' => $_SESSION['usuario_id']
    ]);

    // 6. rowCount() en PHP evalúa "cuántos registros se afectaron". 
    if ($stmt->rowCount() > 0) {
        
        // ¡LIMPEZA FÍSICA ECOLÓGICA! Si SQL sí lo mató, y encontramos una foto, la fulminamos del disco duro.
        if ($rutasMuertas && !empty($rutasMuertas['imagen']) && file_exists($rutasMuertas['imagen'])) {
            unlink($rutasMuertas['imagen']); 
        }

        // Respuesta EXITOSA (200 OK) empaquetada como JSON puro de JavaScript
        // Al imprimir este JSON puro, la red se lo envía como respuesta directo a nuestro archivo main.js
        echo json_encode([
            'exito' => true, 
            'mensaje' => '¡Fila destruida con éxito puro en MySQL!'
        ]);
    } else {
        echo json_encode([
            'exito' => false, 
            'mensaje' => 'La noticia no apareció. Quizá alguien más ya la eliminó hace segundos atrás.'
        ]);
    }

} catch (Exception $e) {
    http_response_code(500); // 500 = Error Crítico del Servidor.
    echo json_encode(['exito' => false, 'mensaje' => 'Error SQL profundo: ' . $e->getMessage()]);
}
?>


