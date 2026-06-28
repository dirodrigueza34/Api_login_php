<?php
// Indicar explícitamente al cliente que la respuesta enviada será en formato JSON
header("Content-Type: application/json");

// Configuración de los parámetros para conectar con el servidor MySQL local
$host = "localhost";
$dbname = "usuarios_db"; 
$username = "root";
$password = ""; // Por defecto en XAMPP/Laragon la contraseña es vacía

try {
    // Inicializar la conexión usando la interfaz segura PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar el manejo de excepciones para atrapar errores de SQL de forma segura
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la conexión falla, se retorna un estado HTTP 500 y el mensaje de error
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión en el servidor: " . $e->getMessage()]);
    exit();
}
