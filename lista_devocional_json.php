<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'conexao.php';

$sql = "SELECT id, data, devocional, referencias FROM devocional ORDER BY data DESC";
$result = $conn->query($sql);

if(!$result){
    echo json_encode(["error" => $conn->error]);
    exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows, JSON_UNESCAPED_UNICODE);
$conn->close();
