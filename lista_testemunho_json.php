<?php
// lista_testemunho_json.php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$mysqli = new mysqli("localhost","root","","sua_base");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => $mysqli->connect_error]);
    exit;
}

$result = $mysqli->query("SELECT * FROM testemunhos ORDER BY id DESC");
$dados  = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
