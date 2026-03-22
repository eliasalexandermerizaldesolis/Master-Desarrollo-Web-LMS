<?php
/**
 * --------------------------------------------------------------------------
 * ARCHIVO DE EJEMPLO DE CONFIGURACIÓN DE BASE DE DATOS (TEMPLATE PÚBLICO)
 * --------------------------------------------------------------------------
 * INSTRUCCIONES PARA INSTALAR EL REPOSITORIO DESDE GITHUB:
 * 1. Clona o descarga este repositorio en tu carpeta local (htdocs de XAMPP).
 * 2. Renombra este archivo de 'database.example.php' a -> 'database.php'
 * 3. Modifica los parámetros inferiores para que calcen con tu MySQL local.
 * 4. Jamás subas el 'database.php' real al repositorio online de producción.
 */

$host = 'localhost';
$port = '3306'; // Depende de la PC: Prueba 3307 si tienes conflicto de puertos con MariaDB
$dbname = 'master_css_fullstack';
$user = 'root'; 
$password = ''; // PON TU CONTRASEÑA LOCAL ENTRE ESTAS COMILLAS ''

try {
    $db = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Fetch como Array simple
} catch (PDOException $e) {
    die("Error crítico de Conexión a Base de Datos. Revisa cómo nombraste tu config/database.php");
}
?>
