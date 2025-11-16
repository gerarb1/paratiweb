<?php
// includes/db.php
$DB_HOST = '127.0.0.1'; // Solo la IP, sin el puerto
$DB_PORT = 3307;        // El puerto va aquí
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'comerce';

// El orden es: Host, Usuario, Contraseña, Base de datos, Puerto
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    die("Error al conectar: " . $conn->connect_error);
}
?>