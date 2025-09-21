<?php
header("Content-Type: application/json; charset=UTF-8");
include 'conexao.php';

$sql = "SELECT id, data, localidade, descricao, imagem FROM galeria ORDER BY data DESC";
$result = mysqli_query($conn, $sql);

$galeria = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Ajuste aqui para a pasta correta /galeria
        $row['imagem'] = "http://192.168.100.13/APIice3/galeria/" . basename($row['imagem']);
        $galeria[] = $row;
    }
}

echo json_encode(["galeria" => $galeria], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
