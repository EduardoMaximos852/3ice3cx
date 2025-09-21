<?php
session_start();
include 'conexao.php';

// Caminhos/uploads
$uploadDir = __DIR__ . "/uploads/";
$uploadURL = "uploads/";

// CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

// POST para deletar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Token inválido.'];
        header("Location: visualizar_eventos.php");
        exit;
    }

    $id = intval($_POST['delete_id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("SELECT imagem_capa FROM eventos WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $imagem = $res->fetch_assoc()['imagem_capa'] ?? null;
        $stmt->close();

        if (!empty($imagem) && file_exists($uploadDir . $imagem)) {
            @unlink($uploadDir . $imagem);
        }

        $stmtDel = $conn->prepare("DELETE FROM eventos WHERE id=?");
        $stmtDel->bind_param("i", $id);
        if ($stmtDel->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Evento excluído com sucesso.'];
        } else {
            $_SESSION['message'] = ['type' => 'danger', 'text' => 'Erro ao excluir evento: ' . $conn->error];
        }
        $stmtDel->close();
    }

    header("Location: vizualizar_eventos.php");
    exit;
}

// Buscar eventos
$result = $conn->query("SELECT id, titulo, descricao, imagem_capa FROM eventos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Eventos</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: Arial, sans-serif; }
        h2 { font-weight: 700; color: #212529; }
        .card { border: none; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); transition: transform .18s; }
        .card:hover { transform: translateY(-6px); }
        .card img { border-radius: 12px 12px 0 0; height: 220px; object-fit: cover; width: 100%; background: #e9ecef; }
        .card-title { font-size: 18px; font-weight: 700; color: #111827; }
        .card-text { font-size: 14px; color: #6b7280; max-height: 60px; overflow: hidden; }
        .btn-sm { border-radius: 18px; font-size: 13px; padding: 6px 12px; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📅 Eventos Cadastrados</h2>
        <div>
            <a href="cadastro_eventos.php" class="btn btn-primary">➕ Novo Evento</a>
        </div>
    </div>

    <!-- Mensagens -->
    <?php if (!empty($_SESSION['message'])): $m = $_SESSION['message']; ?>
        <div class="alert alert-<?= $m['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($m['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <?php if (!empty($row['imagem_capa']) && file_exists($uploadDir . $row['imagem_capa'])): ?>
                            <img src="<?= $uploadURL . htmlspecialchars($row['imagem_capa']) ?>" alt="Imagem do evento">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/800x440.png?text=Sem+Imagem" alt="Sem imagem">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($row['titulo']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars($row['descricao'])) ?></p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="editar_evento.php?id=<?= intval($row['id']) ?>" class="btn btn-warning btn-sm">✏️ Alterar</a>
                                
                                <!-- Form de deletar -->
                                <form method="POST" onsubmit="return confirm('Deseja realmente excluir este evento?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Deletar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Nenhum evento cadastrado.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
