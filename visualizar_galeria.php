<?php
include 'conexao.php';

// Deletar registro
if (isset($_GET['deletar'])) {
    $id = $_GET['deletar'];

    // Buscar a imagem para remover do diretório
    $busca = mysqli_query($conn, "SELECT imagem FROM galeria WHERE id='$id'");
    $dados = mysqli_fetch_assoc($busca);
    if ($dados && file_exists($dados['imagem'])) {
        unlink($dados['imagem']); // Deleta arquivo físico
    }

    mysqli_query($conn, "DELETE FROM galeria WHERE id='$id'");
    echo "<script>alert('Imagem removida com sucesso!'); window.location='visualizar_galeria.php';</script>";
}

// Listar registros
$sql = "SELECT * FROM galeria ORDER BY data DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Galeria</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 900px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: #fafafa; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 180px; object-fit: cover; }
        .card-content { padding: 10px; }
        .card-content p { margin: 5px 0; font-size: 14px; color: #333; }
        .buttons { margin-top: 10px; display: flex; justify-content: space-between; }
        .buttons a { text-decoration: none; padding: 6px 12px; border-radius: 5px; font-size: 14px; }
        .editar { background: #3498db; color: #fff; }
        .editar:hover { background: #2980b9; }
        .deletar { background: #e74c3c; color: #fff; }
        .deletar:hover { background: #c0392b; }
        .voltar { display: block; margin-top: 20px; text-align: center; }
        .voltar a { color: #555; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📸 Galeria de Imagens</h2>

        <div class="grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="card">
                    <img src="<?php echo $row['imagem']; ?>" alt="Imagem da Galeria">
                    <div class="card-content">
                        <p><b>📅 Data:</b> <?php echo $row['data']; ?></p>
                        <p><b>📍 Localidade:</b> <?php echo $row['localidade']; ?></p>
                        <p><b>📝 Descrição:</b> <?php echo $row['descricao']; ?></p>
                        <div class="buttons">
                            <a class="editar" href="editar_galeria.php?id=<?php echo $row['id']; ?>">✏ Editar</a>
                            <a class="deletar" href="visualizar_galeria.php?deletar=<?php echo $row['id']; ?>" onclick="return confirm('Deseja realmente excluir esta imagem?')">🗑 Deletar</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="voltar">
            <a href="painel.php">⬅ Voltar ao Painel</a>
        </div>
    </div>
</body>
</html>
