<?php
$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola mundo</h1>";

$result = $conn->query("SELECT NOW() as fecha");

$row = $result->fetch_assoc();

echo "<p>Conectado a MySQL. Fecha actual: " . $row['fecha'] . "</p>";

$conn->close();
?>