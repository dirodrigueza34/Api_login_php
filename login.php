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

// Buscar el usuario en la base de datos
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Verificar la contraseña
if ($user && password_verify($password, $user["password"])) {

    // Iniciar la sesión del usuario
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Almacenar el nombre del usuario autenticado en la sesión global
    $_SESSION["usuario"] = $user["usuario"];

    http_response_code(200); // Código HTTP de éxito rotundo
    echo json_encode([
        "success" => true,
        "message" => "Autenticación satisfactoria"
    ], JSON_UNESCAPED_UNICODE);
} else {
    // Si falla el usuario o el hash, se envía un estado de no autorizado
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "error" => "Nombre de usuario o contraseña incorrectos"
    ], JSON_UNESCAPED_UNICODE);
}
?>
