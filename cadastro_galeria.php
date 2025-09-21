<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = $_POST['data'];
    $localidade = $_POST['localidade'];
    $descricao = $_POST['descricao'];

    // Upload da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $diretorio = "galeria/";
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $nomeArquivo = basename($_FILES["imagem"]["name"]);
        $caminhoArquivo = $diretorio . uniqid() . "_" . $nomeArquivo;

        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $caminhoArquivo)) {
            $sql = "INSERT INTO galeria (data, localidade, descricao, imagem) 
                    VALUES ('$data', '$localidade', '$descricao', '$caminhoArquivo')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Imagem adicionada com sucesso!'); window.location='cadastro_galeria.php';</script>";
            } else {
                echo "Erro ao salvar no banco: " . mysqli_error($conn);
            }
        } else {
            echo "Erro ao mover o arquivo!";
        }
    } else {
        echo "Nenhuma imagem enviada!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Galeria</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: #4CAF50; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #45a049; }
        .voltar { display: block; margin-top: 15px; text-align: center; }
        .voltar a { color: #555; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cadastrar Imagem na Galeria</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="data">Data:</label>
            <input type="date" name="data" required>

            <label for="localidade">Localidade:</label>
            <input type="text" name="localidade" required>

            <label for="descricao">Descrição:</label>
            <textarea name="descricao" rows="3"></textarea>

            <label for="imagem">Imagem:</label>
            <input type="file" name="imagem" accept="image/*" required>

            <button type="submit">Adicionar</button>
        </form>
        <div class="voltar">
            <a href="painel.php">⬅ Voltar ao Painel</a>
        </div>
    </div>
</body>
</html>
