<?php
$servername = "localhost"; // geralmente localhost
$username   = "root";      // usuário do MySQL no XAMPP
$password   = "";          // senha (por padrão no XAMPP é vazio)
$dbname     = "dadosice3";    // coloque aqui o nome do banco de dados

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>

