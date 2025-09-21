<?php
session_start();
include 'conexao.php';

$uploadDir = __DIR__ . "/uploads/pastores/"; // pasta física
$uploadURL = "uploads/pastores/"; // caminho relativo para HTML

// Gera token CSRF se não existir
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

// Tratamento do POST para deletar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Token inválido.'];
        header("Location: visualizar_pastores.php");
        exit;
    }

    $id = intval($_POST['delete_id'] ?? 0);
    if ($id <= 0) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'ID inválido.'];
        header("Location: visualizar_pastores.php");
        exit;
    }

    // Pega imagem
    $stmt = $conn->prepare("SELECT imagem FROM pastores WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $imagem = null;
    if ($row = $res->fetch_assoc()) {
        $imagem = $row['imagem'];
    }
    $stmt->close();

    // Apaga arquivo físico
    if (!empty($imagem)) {
        $filePath = $uploadDir . $imagem;
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    // Deleta registro
    $stmtDel = $conn->prepare("DELETE FROM pastores WHERE id = ?");
    $stmtDel->bind_param("i", $id);
    if ($stmtDel->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Pastor excluído com sucesso.'];
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Erro ao excluir: ' . $conn->error];
    }
    $stmtDel->close();
    header("Location: visualizar_pastores.php");
    exit;
}

// Busca todos pastores
$result = $conn->query("SELECT * FROM pastores ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Visualizar Pastores</title>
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
    .btn-primary { border-radius: 22px; padding: 10px 18px; }
</style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Pastores Cadastrados</h2>
        <div>
            <a href="cadastro_pastores.php" class="btn btn-primary">➕ Novo Pastor</a>
            <a href="painel.php" class="btn btn-secondary">⬅️ Voltar ao Painel</a>
        </div>
    </div>

    <!-- Mensagens -->
    <?php if(!empty($_SESSION['message'])): 
        $m = $_SESSION['message'];
    ?>
        <div class="alert alert-<?php echo ($m['type']==='success')?'success':'danger'; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($m['text']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php unset($_SESSION['message']); endif; ?>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <?php if(!empty($row['imagem']) && file_exists($uploadDir . $row['imagem'])): ?>
                            <img src="<?php echo $uploadURL . htmlspecialchars($row['imagem']); ?>" alt="Imagem do pastor">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/800x440.png?text=Sem+Imagem" alt="Sem imagem">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['nome']); ?></h5>
                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars("Cidade de Origem: ".$row['cidade_origem']."\nSeminário: ".$row['seminario']."\nData Admissão: ".$row['data_admissao'])); ?>
                            </p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="editar_pastor.php?id=<?php echo intval($row['id']); ?>" class="btn btn-warning btn-sm">✏️ Alterar</a>
                                <button onclick="deletarPastor(<?php echo $row['id']; ?>)" class="btn btn-danger btn-sm">🗑️ Deletar</button>
                                <form id="deleteForm<?php echo $row['id']; ?>" method="POST" style="display:none;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Nenhum pastor cadastrado.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function deletarPastor(id){
    if(confirm("Tem certeza que deseja deletar este pastor?")){
        document.getElementById('deleteForm'+id).submit();
    }
}
</script>
</body>
</html>
