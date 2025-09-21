<?php
session_start();
include 'conexao.php';

$uploadDir = __DIR__ . "/uploads/pastores/"; // pasta para salvar imagens

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $data_nasc = $_POST['data_nasc'] ?? null;
    $telefone = $_POST['telefone'] ?? '';
    $conjuge = $_POST['conjuge'] ?? '';
    $filhos = intval($_POST['filhos'] ?? 0);
    $cidade_origem = $_POST['cidade_origem'] ?? '';
    $seminario = $_POST['seminario'] ?? '';
    $data_admissao = $_POST['data_admissao'] ?? null;

    $imagemNome = null;

    // Upload de imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['imagem']['tmp_name'];
        $originalName = basename($_FILES['imagem']['name']);
        $imagemNome = time() . "_" . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $originalName);
        move_uploaded_file($tmpName, $uploadDir . $imagemNome);
    }

    // Inserção no banco
    $stmt = $conn->prepare("INSERT INTO pastores 
        (nome, endereco, data_nasc, telefone, conjuge, filhos, cidade_origem, seminario, data_admissao, imagem) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssisiss",
        $nome,
        $endereco,
        $data_nasc,
        $telefone,
        $conjuge,
        $filhos,
        $cidade_origem,
        $seminario,
        $data_admissao,
        $imagemNome
    );

    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Pastor cadastrado com sucesso.'];
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Erro: ' . $conn->error];
    }

    $stmt->close();
    header("Location: cadastro_pastores.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Pastores</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2>Cadastro de Pastores</h2>
    
    <?php if(!empty($_SESSION['message'])): 
        $m = $_SESSION['message'];
    ?>
        <div class="alert alert-<?php echo $m['type'] === 'success' ? 'success' : 'danger'; ?>">
            <?php echo htmlspecialchars($m['text']); ?>
        </div>
    <?php unset($_SESSION['message']); endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label>Nome:</label><input type="text" name="nome" class="form-control" required></div>
        <div class="mb-3"><label>Endereço:</label><input type="text" name="endereco" class="form-control"></div>
        <div class="mb-3"><label>Data de Nascimento:</label><input type="date" name="data_nasc" class="form-control"></div>
        <div class="mb-3"><label>Telefone:</label><input type="text" name="telefone" class="form-control"></div>
        <div class="mb-3"><label>Cônjuge:</label><input type="text" name="conjuge" class="form-control"></div>
        <div class="mb-3"><label>Filhos:</label><input type="number" name="filhos" class="form-control" min="0"></div>
        <div class="mb-3"><label>Cidade de Origem:</label><input type="text" name="cidade_origem" class="form-control"></div>
        <div class="mb-3"><label>Seminário:</label><input type="text" name="seminario" class="form-control"></div>
        <div class="mb-3"><label>Data de Admissão:</label><input type="date" name="data_admissao" class="form-control"></div>
        <div class="mb-3"><label>Imagem:</label><input type="file" name="imagem" class="form-control" accept="image/*"></div>
         <div class="d-flex justify-content-between">
            <a href="painel.php" class="btn btn-secondary">⬅️ Voltar ao Painel</a>
        <button type="submit" class="btn btn-primary">Cadastrar Pastor</button>
    </form>
</div>
</body>
</html>
