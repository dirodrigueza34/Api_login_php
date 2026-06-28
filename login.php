<?php
// Indicar que la respuesta será en JSON
header("Content-Type: application/json");

// Importar la conexión
require_once "configuracion/db.php";


// Validar datos recibidos
if (!isset($data["usuario"]) || !isset($data["password"])) {
    echo json_encode(["error" => "Debe enviar usuario y contraseña"]);
    exit();
}

$username = $data["usuario"];
$password = $data["password"];

// Verificar los datos del usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user["password"])) {
    // Credenciales válidas, generar un token de sesión o JWT
    http_response_code(200);
    echo json_encode(["message" => "Inicio de sesión exitoso"]);
} else {
    // Credenciales inválidas
    http_response_code(401);
    echo json_encode(["error" => "Nombre de usuario o contraseña incorrectos"]);
}
