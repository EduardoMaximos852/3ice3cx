<?php
// Exibir erros
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexao.php';

$mensagem = '';

// Processa envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $resumo = $_POST['resumo'] ?? '';
    $conteudo = $_POST['conteudo'] ?? '';
    $referencias = $_POST['referencias'] ?? '';
    $data_publicacao = $_POST['data_publicacao'] ?? date('Y-m-d');

    if ($titulo == '' || $resumo == '' || $conteudo == '') {
        $mensagem = "Campos obrigatórios: título, resumo e conteúdo";
    } else {
        $stmt = $conn->prepare("INSERT INTO estudos_biblicos 
            (titulo, resumo, conteudo, referencias, data_publicacao)
            VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $titulo, $resumo, $conteudo, $referencias, $data_publicacao);

        if ($stmt->execute()) {
            $mensagem = "Estudo cadastrado com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Busca estudos existentes
$result = $conn->query("SELECT id, titulo, resumo, conteudo, referencias, data_publicacao
                        FROM estudos_biblicos
                        ORDER BY data_publicacao DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Estudos Bíblicos</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f9f9f9; }
        h1, h2 { color: #2c3e50; }
        .mensagem { padding: 10px; margin-bottom: 20px; background: #e0f7fa; border-left: 4px solid #007BFF; color: #007BFF; }
        form { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); margin-bottom: 30px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; }
        button { padding: 12px 20px; background: #007BFF; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .card { background: #fff; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card h3 { margin: 0 0 8px 0; color: #007BFF; }
        .card small { display: block; margin-bottom: 8px; color: #555; }
        .card p { margin-bottom: 8px; line-height: 1.5; color: #333; }
        .btn-voltar { display: inline-block; margin-bottom: 20px; padding: 10px 16px; background: #6c757d; color: #fff; border-radius: 8px; text-decoration: none; }
        .btn-voltar:hover { background: #5a6268; }
    </style>
</head>
<body>

<h1>Cadastro de Estudos Bíblicos</h1>

<a href="painel.php" class="btn-voltar">← Voltar ao Painel</a>

<?php if($mensagem != ''): ?>
    <div class="mensagem"><?= $mensagem ?></div>
<?php endif; ?>

<form method="post" action="">
    <label>Título*</label>
    <input type="text" name="titulo" required>

    <label>Resumo*</label>
    <textarea name="resumo" rows="2" required></textarea>

    <label>Conteúdo*</label>
    <textarea name="conteudo" rows="5" required></textarea>

    <label>Referências</label>
    <input type="text" name="referencias">

    <label>Data de Publicação</label>
    <input type="date" name="data_publicacao" value="<?= date('Y-m-d') ?>">

    <button type="submit">Cadastrar Estudo</button>
</form>

<h2>Estudos Cadastrados</h2>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3><?= htmlspecialchars($row['titulo']) ?></h3>
            <small>Publicado em: <?= $row['data_publicacao'] ?></small>
            <p><strong>Resumo:</strong> <?= nl2br(htmlspecialchars($row['resumo'])) ?></p>
            <p><strong>Referências:</strong> <?= htmlspecialchars($row['referencias']) ?></p>
            <p><?= nl2br(htmlspecialchars($row['conteudo'])) ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Nenhum estudo cadastrado.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
