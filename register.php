<?php
// Indicar explícitamente al cliente que la respuesta enviada será en formato JSON
header("Content-Type: application/json");

// Importar la conexión
require_once "configuracion/db.php";

// Verificar que la solicitud sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
    exit();
}

// recibir los datos en formato JSON 
$data = json_decode(file_get_contents("php://input"), true);

// Validar que lleguen usuarios y contraseña
if (!isset($data["usuario"]) || !isset($data["password"])) {
    echo json_encode(["error" => "Debe enviar usuario y contraseña"]);
    exit();
}

$username = $data["usuario"];
$password = $data["password"];

// Verificar si el usuario ya existe
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ? OR password= ?");
$stmt->execute([$username, $password]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(["error" => "El nombre de usuario o la contraseña ya están en uso"]);
    exit();
}

// Hashear la contraseña
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insertar el nuevo usuario en la base de datos
$stmt = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
if ($stmt->execute([$username, $hashed_password])) {
    // respuesta exitosa
    http_response_code(201);
    echo json_encode(["message" => "Usuario registrado correctamente"]);
} else {
    // error si la inserción falla
    http_response_code(500);
    echo json_encode(["error" => "Error al registrar el usuario"
    ]);
}
?>