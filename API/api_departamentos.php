<?php
header("Content-Type: application/json; charset=UTF-8");
include 'conexao.php';

// Buscar departamentos
$sql = "SELECT id, nome FROM departamentos ORDER BY nome ASC";
$result = $conn->query($sql);

$departamentos = [];
while($row = $result->fetch_assoc()) {
    $departamentos[] = $row;
}

echo json_encode($departamentos, JSON_UNESCAPED_UNICODE);
?>
