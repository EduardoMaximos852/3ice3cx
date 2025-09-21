<?php
// Exibir erros para depuração
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexao.php';

// Busca todos os estudos
$result = $conn->query("SELECT id, titulo, resumo, referencias, data_publicacao
                        FROM estudos_biblicos
                        ORDER BY data_publicacao DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Estudos Bíblicos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        h1 { color: #2c3e50; margin-bottom: 20px; }
        .card { background: #fff; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card h3 { margin: 0 0 8px 0; color: #007BFF; }
        .card small { display: block; margin-bottom: 8px; color: #555; }
        .card p { margin-bottom: 8px; line-height: 1.5; color: #333; }
        .btn-visualizar { display: inline-block; padding: 8px 16px; background: #28a745; color: #fff; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .btn-visualizar:hover { background: #218838; }
        .btn-voltar { display: inline-block; margin-bottom: 20px; padding: 10px 16px; background: #6c757d; color: #fff; border-radius: 8px; text-decoration: none; }
        .btn-voltar:hover { background: #5a6268; }
    </style>
</head>
<body>

<h1>Lista de Estudos Bíblicos</h1>

<a href="painel.php" class="btn-voltar">← Voltar ao Painel</a>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3><?= $row['titulo'] ?></h3>
            <small>Publicado em: <?= $row['data_publicacao'] ?></small>
            <p><strong>Resumo:</strong> <?= $row['resumo'] ?></p>
            <p><strong>Referências:</strong> <?= $row['referencias'] ?></p>
            <a href="visualizar_estudo.php?id=<?= $row['id'] ?>" class="btn-visualizar">Visualizar</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Nenhum estudo cadastrado.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
