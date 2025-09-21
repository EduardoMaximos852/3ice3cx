<?php
// lista_pastores_json.php
header('Content-Type: application/json; charset=utf-8');

include 'conexao.php';

// Caminho base para as imagens
$baseURL = "http://192.168.100.13/APIice3/uploads/pastores/";

// Busca todos os pastores
$sql = "SELECT id, nome, endereco, data_nasc, telefone, conjuge, filhos, cidade_origem, seminario, data_admissao, imagem 
        FROM pastores 
        ORDER BY id DESC";
$result = $conn->query($sql);

$pastores = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Monta URL completa da imagem (se existir)
        $imagemUrl = null;
        if (!empty($row['imagem'])) {
            $imagemUrl = $baseURL . $row['imagem'];
        }

        $pastores[] = [
            'id'            => intval($row['id']),
            'nome'          => $row['nome'],
            'endereco'      => $row['endereco'],
            'data_nasc'     => $row['data_nasc'],
            'telefone'      => $row['telefone'],
            'conjuge'       => $row['conjuge'],
            'filhos'        => intval($row['filhos']),
            'cidade_origem' => $row['cidade_origem'],
            'seminario'     => $row['seminario'],
            'data_admissao' => $row['data_admissao'],
            'imagem'        => $row['imagem'],      // nome do arquivo
            'imagem_url'    => $imagemUrl           // URL completa para exibir no Flutter
        ];
    }
}

// Retorna JSON
echo json_encode($pastores, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
