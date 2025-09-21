<?php
session_start();
include 'conexao.php';

// Gera token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Token inválido!'];
        header("Location: cadastro_pregacao.php");
        exit;
    }

    $data = $_POST['data'];
    $versiculo = trim($_POST['versiculo']);
    $pastor = trim($_POST['pastor']);
    $resumo = trim($_POST['resumo']);

    if ($data && $versiculo && $pastor && $resumo) {
        $stmt = $conn->prepare("INSERT INTO pregacoes (data, versiculo, pastor, resumo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $data, $versiculo, $pastor, $resumo);
        if ($stmt->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Pregação cadastrada com sucesso!'];
        } else {
            $_SESSION['message'] = ['type' => 'danger', 'text' => 'Erro ao salvar: ' . $conn->error];
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Preencha todos os campos.'];
    }

    header("Location: cadastro_pregacao.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pregação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2>🎤 Cadastrar Pregação</h2>
    <a href="painel.php" class="btn btn-secondary mb-3">⬅️ Voltar</a>

    <?php if (!empty($_SESSION['message'])): 
        $m = $_SESSION['message']; ?>
        <div class="alert alert-<?= $m['type'] ?>"><?= $m['text'] ?></div>
        <?php unset($_SESSION['message']); endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="mb-3">
            <label class="form-label">Data</label>
            <input type="date" name="data" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Versículo Base</label>
            <input type="text" name="versiculo" class="form-control" placeholder="Ex: João 3:16" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pastor</label>
            <input type="text" name="pastor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Resumo da Pregação</label>
            <textarea name="resumo" rows="6" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
    </form>
</div>
</body>
</html>
