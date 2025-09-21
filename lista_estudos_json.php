<?php
header("Content-Type: application/json; charset=UTF-8");
include 'conexao.php';

$sql = "SELECT id, titulo, resumo, conteudo, referencias, data_publicacao 
        FROM estudos_biblicos 
        ORDER BY data_publicacao DESC";

$result = $conn->query($sql);

$rows = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

// Sempre retorna JSON
echo json_encode($rows, JSON_UNESCAPED_UNICODE);

$conn->close();
?>
