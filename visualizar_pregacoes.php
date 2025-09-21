<?php
session_start();
include 'conexao.php';

// Busca todas as pregações
$result = $conn->query("SELECT * FROM pregacoes ORDER BY data DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Pregações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🎤 Pregações</h2>
        <a href="cadastro_pregacao.php" class="btn btn-primary">➕ Nova Pregação</a>
    </div>
    <a href="painel.php" class="btn btn-secondary mb-3">⬅️ Voltar</a>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="list-group">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="list-group-item">
                    <h5 class="mb-1"><?= htmlspecialchars($row['versiculo']) ?> - <?= htmlspecialchars($row['pastor']) ?></h5>
                    <small class="text-muted"><?= date('d/m/Y', strtotime($row['data'])) ?></small>
                    <p class="mb-1"><?= nl2br(htmlspecialchars($row['resumo'])) ?></p>
                    <div class="mt-2">
                        <a href="editar_pregacao.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Alterar</a>
                        <a href="deletar_pregacao.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir?')">🗑 Deletar</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Nenhuma pregação cadastrada.</div>
    <?php endif; ?>
</div>
</body>
</html>
