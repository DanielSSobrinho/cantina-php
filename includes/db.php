<?php
// Ajuste estas credenciais conforme seu ambiente (XAMPP/Hostinger)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cantina_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão com o banco: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>