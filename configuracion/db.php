<?php
// Configuración de la conexión a la base de datos MySQL
$host = "localhost";
$dbname = "usuarios_api";
$username = "root";
$password = "";

try {

    // Crear la conexión utilizando PDO
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Configurar PDO para mostrar excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Detener la ejecución si ocurre un error de conexión
    die("Error de conexión a la base de datos: " . $e->getMessage());

}
?>
