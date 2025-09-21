<?php
include 'conexao.php';

// Busca simples
$busca = "";
if(isset($_GET['busca'])) {
    $busca = $conn->real_escape_string($_GET['busca']);
    $sql = "SELECT * FROM membros 
            WHERE nome LIKE '%$busca%' 
            OR profissao LIKE '%$busca%' 
            OR cargo LIKE '%$busca%' 
            ORDER BY nome ASC";
} else {
    $sql = "SELECT * FROM membros ORDER BY nome ASC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Membros - Painel Igreja</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    body {
        background: linear-gradient(to right, #e0f0ff, #f4f7fb);
        font-family: 'Segoe UI', sans-serif;
    }
    .container {
        margin-top: 40px;
    }
    h2 {
        color: #0d6efd;
        font-weight: 600;
    }
    .btn-voltar {
        margin-bottom: 25px;
    }
    .search-bar {
        margin-bottom: 30px;
    }
    .card-member {
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
        background: #ffffff;
    }
    .card-member:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.2);
    }
    .card-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #0d6efd;
        margin-bottom: 10px;
    }
    .card-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .card-text {
        font-size: 0.85rem;
        color: #555;
        margin-bottom: 4px;
    }
    .action-buttons a {
        margin: 2px;
    }
</style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-center"><i class="fas fa-users"></i> Membros da Igreja</h2>

    <!-- Botão Voltar -->
    <a href="painel.php" class="btn btn-secondary btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>

    <!-- Busca -->
    <form method="GET" class="d-flex search-bar">
        <input type="text" name="busca" class="form-control me-2" placeholder="Buscar por nome, profissão ou cargo..." value="<?= htmlspecialchars($busca) ?>">
        <button class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
    </form>

    <!-- Lista de Membros -->
    <div class="row g-4">
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card card-member p-3 text-center">
                        <?php
$foto = !empty($row['foto']) ? "assets/img_membros/" . htmlspecialchars($row['foto']) : "";
?>
<?php if($foto && file_exists($foto)): ?>
    <img src="<?= $foto ?>" alt="foto" class="card-img">
<?php else: ?>
    <i class="fas fa-user-circle fa-4x text-primary mb-2"></i>
<?php endif; ?>
                        <h5 class="card-title"><?= htmlspecialchars($row['nome']) ?></h5>
                        <p class="card-text"><strong>Profissão:</strong> <?= htmlspecialchars($row['profissao']) ?></p>
                        <p class="card-text"><strong>Cargo:</strong> <?= htmlspecialchars($row['cargo']) ?></p>
                        <p class="card-text"><strong>Telefone:</strong> <?= htmlspecialchars($row['fone']) ?></p>
                        <p class="card-text"><strong>Congregação:</strong> <?= htmlspecialchars($row['data_congre']) ?></p>
                        <p class="card-text"><strong>Nascimento:</strong> <?= htmlspecialchars($row['data_nasc']) ?></p>

                        <div class="mt-2 action-buttons">
                            <a href="editar_membro.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                            <a href="excluir_membro.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Excluir" onclick="return confirm('Deseja realmente excluir este membro?')"><i class="fas fa-trash"></i></a>
                            <a href="imprimir_membro.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info" title="Imprimir"><i class="fas fa-print"></i></a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">Nenhum membro encontrado.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
