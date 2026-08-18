<?php 
$servername = "localhost";
$username = "u683328808_ipbxtxwk";
$password = "Feupa2025";
$dbname = "u683328808_feupa2025";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Definir charset para utf8
$conn->set_charset("utf8mb4");




?>
