<?php
session_start();
include 'conexao.php';

// Gera token CSRF se não existir
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

// Tratamento de exclusão
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Token inválido.'];
        header("Location: visualizar_devocional.php");
        exit;
    }

    $id = intval($_POST['delete_id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM devocional WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Devocional excluído com sucesso.'];
        } else {
            $_SESSION['message'] = ['type' => 'danger', 'text' => 'Erro ao excluir devocional: ' . $conn->error];
        }
        $stmt->close();
    }
    header("Location: visualizar_devocional.php");
    exit;
}

// Busca todos devocionais
$result = $conn->query("SELECT id, data, devocional, referencias FROM devocional ORDER BY data DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Devocionais</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: Arial, sans-serif; }
        h2 { font-weight: 700; color: #212529; }
        .card { border: none; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); transition: transform .18s; }
        .card:hover { transform: translateY(-6px); }
        .card-title { font-size: 18px; font-weight: 700; color: #111827; }
        .card-text { font-size: 14px; color: #374151; }
        .btn-sm { border-radius: 18px; font-size: 13px; padding: 6px 12px; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📖 Devocionais</h2>
        <a href="cadastro_devocional.php" class="btn btn-primary">➕ Novo Devocional</a>
    </div>

    <!-- Mensagens -->
    <?php if (!empty($_SESSION['message'])): 
        $m = $_SESSION['message']; ?>
        <div class="alert alert-<?= $m['type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($m['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 p-3">
                        <h5 class="card-title">📅 <?= date("d/m/Y", strtotime($row['data'])) ?></h5>
                        <p class="card-text"><strong>Texto:</strong><br><?= nl2br(htmlspecialchars($row['devocional'])) ?></p>
                        <p class="card-text"><strong>Referências:</strong> <?= htmlspecialchars($row['referencias']) ?></p>
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="editar_devocional.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Alterar</a>

                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">🗑️ Deletar</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Nenhum devocional cadastrado.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
