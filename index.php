<?php
// "localhost" significa que la base de datos está en tu propio computador.
$host = "localhost";
// Nombre de la base de datos que vas a usar.
$dbname = "Tarea_DataBase";
// Usuario de MySQL. En XAMPP normalmente es "root".
$user = "root";
// Contraseña del usuario. En XAMPP suele estar vacía.
$pass = "";

try {

    // Crea un nuevo objeto PDO para conectarse a MySQL.
    // "mysql:host=...;dbname=..." define el tipo de base de datos y su ubicación.
    // charset=utf8 asegura que se manejen bien tildes y caracteres especiales.
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    // Configura PDO para que muestre errores de forma clara (modo excepción).
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Si todo sale bien, no se muestra nada, pero la conexión queda lista para usarse.

} catch (PDOException $e) {

    // Si ocurre un error al conectar, se captura aquí.
    // "die()" detiene el programa y muestra el mensaje de error.
    die("Error de conexión: " . $e->getMessage());
}