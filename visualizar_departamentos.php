<?php
header('Content-Type: application/json; charset=utf-8');
include 'conexao.php';

$departamentos = [];
$result = $conn->query("SELECT d.id, d.nome, COUNT(m.id) as quantidade_membros
                        FROM departamentos d
                        LEFT JOIN membros m ON m.departamento_id = d.id
                        GROUP BY d.id, d.nome
                        ORDER BY d.nome ASC");

while($row = $result->fetch_assoc()) {
    $departamentos[] = $row;
}

echo json_encode($departamentos, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
exit; // Garante que nada mais seja enviado
?>
