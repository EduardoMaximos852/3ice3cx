<?php
session_start();
include 'conexao.php';

// Gera token CSRF se não existir
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

// Tratamento do POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['message'] = ['type'=>'danger','text'=>'Token inválido.'];
        header("Location: cadastro_visitas.php");
        exit;
    }

    $data = $_POST['data'] ?? '';
    $cor = $_POST['cor'] ?? 'azul';
    $descricao = $_POST['descricao'] ?? '';

    if (empty($data) || empty($descricao)) {
        $_SESSION['message'] = ['type'=>'danger','text'=>'Preencha todos os campos obrigatórios.'];
    } else {
        $stmt = $conn->prepare("INSERT INTO visitas (data, cor, descricao) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data, $cor, $descricao);
        if ($stmt->execute()) {
            $_SESSION['message'] = ['type'=>'success','text'=>'Visita cadastrada com sucesso!'];
        } else {
            $_SESSION['message'] = ['type'=>'danger','text'=>'Erro ao cadastrar: '.$conn->error];
        }
        $stmt->close();
    }
    header("Location: cadastro_visitas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Visitas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background:#f8f9fa; }
        .card { border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
        .btn-primary { border-radius:22px; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📅 Cadastrar Visita</h2>
        <a href="painel.php" class="btn btn-secondary">🔙 Voltar</a>
    </div>

    <!-- Mensagens -->
    <?php if (!empty($_SESSION['message'])): 
        $m = $_SESSION['message']; ?>
        <div class="alert alert-<?php echo $m['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($m['text']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="card p-4">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <div class="mb-3">
                <label for="data" class="form-label">Data da Visita:</label>
                <input type="date" class="form-control" id="data" name="data" required>
            </div>
            <div class="mb-3">
                <label for="cor" class="form-label">Status/Cor:</label>
                <select class="form-select" id="cor" name="cor">
                    <option value="azul">Azul - Confirmada</option>
                    <option value="amarelo">Amarelo - Pendente</option>
                    <option value="vermelho">Vermelho - Cancelada</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição:</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">➕ Cadastrar Visita</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
