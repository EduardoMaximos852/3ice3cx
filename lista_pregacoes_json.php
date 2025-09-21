<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include 'conexao.php';

$response = [];

$sql = "SELECT id, data, versiculo, pastor, resumo FROM pregacoes ORDER BY data DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "error" => true,
        "message" => "Erro na consulta: " . $conn->error
    ]);
}
$conn->close();
?>
