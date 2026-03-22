<?php
/**
 * ARCHIVO DE INICIO DE SESIÓN SECRETO (Backend)
 * Aquí llega la información cuando el usuario presiona "Entrar".
 */

// 1. Iniciar la sesión global para poder guardar datos en el navegador del usuario temporalmente
session_start();

// 2. Traer la conexión a la Base de datos
require 'config/database.php';

// 3. Revisar si la información llegó por el método correcto (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtenemos los datos del formulario (los "name" de los inputs)
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    // Validacion básica: si están vacíos, lo devolvemos con error.
    if (empty($usuario) || empty($contrasena)) {
        $_SESSION['error_login'] = "Por favor, rellena tu usuario y contraseña.";
        header('Location: index.php');
        exit;
    }

    try {
        // 4. Buscar al usuario en la base de datos de forma segura (evitando SQL Injection)
        $stmt = $db->prepare('SELECT id, nombre_usuario, password_hash, rol FROM usuarios WHERE nombre_usuario = :user');
        $stmt->execute(['user' => $usuario]);
        
        $user_data = $stmt->fetch(); // Obtenemos el registro (o falso si no existe)

        // 5. Comparar la contraseña escrita ('admin123') con el Hash encriptado guardado ('$2y$10$tZ27M.pQ7y...')
        if ($user_data && password_verify($contrasena, $user_data['password_hash'])) {
            // ¡LOGIN EXITOSO!
            
            // Guardamos pequeños "tickets" en la memoria del navegador confirmando quién es:
            $_SESSION['usuario_id'] = $user_data['id'];
            $_SESSION['usuario_nombre'] = $user_data['nombre_usuario'];
            $_SESSION['usuario_rol'] = $user_data['rol'];
            
            // Lo redirigimos de vuelta al Inicio
            header('Location: index.php');
            exit;
        } else {
            // LOGIN FALLIDO: Usuario o clave incorrecta
            $_SESSION['error_login'] = "Credenciales incorrectas. Revisa tus datos.";
            header('Location: index.php');
            exit;
        }
    } catch (Exception $e) {
        $_SESSION['error_login'] = "Problema con la base de datos.";
        header('Location: index.php');
        exit;
    }
} else {
    // Si alguien intenta entrar a localhost:8000/login.php escribiendo en la barra del navegador
    header('Location: index.php');
    exit;
}
?>
