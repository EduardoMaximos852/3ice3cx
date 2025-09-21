<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$user = "root";
$pass = ""; // sua senha do MySQL
$db = "dadosice3";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Falha na conexão"]);
    exit();
}

$sql = "SELECT nome, profissao, fone, cargo, data_congre, data_nasc, foto FROM membros";
$result = $conn->query($sql);

$membros = [];
while ($row = $result->fetch_assoc()) {
    $membros[] = $row;
}

echo json_encode($membros);

$conn->close();
?>