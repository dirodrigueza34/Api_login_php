<?php
// Indicar que la respuesta será en formato JSON
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Importar la conexión a la base de datos
require_once "configuracion/db.php";

// Verificar que la solicitud sea de tipo POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "error" => "Método no permitido"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Recibir los datos enviados en formato JSON
$data = json_decode(file_get_contents("php://input"), true);


// Validar que el JSON no esté vacío
if (!$data) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "No se recibieron datos"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Validar que lleguen usuario y contraseña
if (!isset($data["usuario"]) || !isset($data["password"])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Debe enviar usuario y contraseña"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Guardar los datos recibidos
$username = trim($data["usuario"]);
$password = trim($data["password"]);

// Verificar si el usuario ya existe
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Si el usuario ya existe, no permitir el registro
if ($user) {
    http_response_code(409);
    echo json_encode([
        "success" => false,
        "error" => "El usuario ya está registrado"
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// Encriptar la contraseña
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Registrar el nuevo usuario
$stmt = $pdo->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");

if ($stmt->execute([$username, $hashed_password])) {

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente"
    ], JSON_UNESCAPED_UNICODE);

} else {

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Error al registrar el usuario"
    ], JSON_UNESCAPED_UNICODE);

}
?>
