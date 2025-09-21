<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include 'conexao.php'; // conexão com o banco MySQL

$sql = "SELECT id, data, descricao, cor FROM visitas ORDER BY data ASC";
$result = $conn->query($sql);

$visitas = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $visitas[] = [
            "id" => (int)$row["id"],
            "data" => $row["data"], // formato: YYYY-MM-DD
            "descricao" => $row["descricao"],
            "cor" => strtolower($row["cor"]) // padroniza a cor
        ];
    }
}

echo json_encode($visitas, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>
