<?php
header('Content-Type: application/json');

// Conexão com banco
include 'conexao.php';
// Caminho base das imagens
$baseURL = "http://192.168.100.13/APIice3/uploads/";

// Buscar todos os eventos, o mais recente primeiro
$sql = "SELECT id, titulo, descricao, imagem_capa FROM eventos ORDER BY id DESC";
$result = $conn->query($sql);

$eventos = [];
while ($row = $result->fetch_assoc()) {
    // Adiciona URL completa da imagem
    $row['imagem_url'] = !empty($row['imagem_capa']) ? $baseURL . $row['imagem_capa'] : null;
    $eventos[] = $row;
}

// Retorna JSON
echo json_encode($eventos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
