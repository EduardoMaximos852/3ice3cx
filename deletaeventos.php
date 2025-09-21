<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0); // não exibir erros como HTML

include 'conexao.php';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro na conexão: " . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Método inválido. Use POST."]);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    echo json_encode(["success" => false, "message" => "ID inválido."]);
    exit;
}

$sql = "DELETE FROM eventos WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Evento deletado com sucesso!"]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao deletar: " . $conn->error]);
}
?>
