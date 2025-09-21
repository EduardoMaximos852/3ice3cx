<?php
include 'conexao.php';

// Buscar departamentos para select
$deptResult = $conn->query("SELECT * FROM departamentos ORDER BY nome ASC");

// Cadastro
$msg = $erro = "";
if(isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $profissao = $_POST['profissao'];
    $fone = $_POST['fone'];
    $cargo = $_POST['cargo'];
    $data_congre = $_POST['data_congre'];
    $data_nasc = $_POST['data_nasc'];
    $departamento_id = $_POST['departamento_id'];

    $sql = "INSERT INTO membros (nome, profissao, fone, cargo, data_congre, data_nasc, departamento_id) 
            VALUES ('$nome','$profissao','$fone','$cargo','$data_congre','$data_nasc','$departamento_id')";

    if($conn->query($sql)) {
        $msg = "Membro cadastrado com sucesso!";
    } else {
        $erro = "Erro ao cadastrar: " . $conn->error;
    }
}

// Buscar lista de membros com JOIN para pegar o nome do departamento
$membrosResult = $conn->query("
    SELECT m.*, d.nome AS departamento_nome 
    FROM membros m
    LEFT JOIN departamentos d ON m.departamento_id = d.id
    ORDER BY m.nome ASC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Membros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
body {
    background: linear-gradient(to right, #e0f0ff, #f4f7fb);
    font-family: 'Segoe UI', sans-serif;
}
.container { margin-top: 40px; max-width: 800px; }
h2 { color: #0d6efd; text-align:center; margin-bottom: 30px; font-weight:600; }
.card-form { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.12); transition: all 0.3s ease; }
.card-form:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(0,0,0,0.2); }
.form-label { font-weight: 600; color: #0d6efd; }
.btn-primary { background-color: #0d6efd; border: none; }
.table thead { background-color: #0d6efd; color: #fff; }
.table tbody tr:hover { background-color: #e0f0ff; }
.alert { margin-top: 15px; }
</style>
</head>
<body>
<div class="container">

    <h2><i class="fas fa-user-plus"></i> Cadastro de Membros</h2>

    <!-- Mensagens -->
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if($erro): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>

    <!-- Formulário -->
    <div class="card card-form mb-4">
        <form method="POST">
            <div class="mb-3"><label class="form-label">Nome do Membro</label><input type="text" class="form-control" name="nome" required></div>
            <div class="mb-3"><label class="form-label">Profissão</label><input type="text" class="form-control" name="profissao"></div>
            <div class="mb-3"><label class="form-label">Telefone</label><input type="text" class="form-control" name="fone"></div>
            <div class="mb-3"><label class="form-label">Cargo</label><input type="text" class="form-control" name="cargo"></div>
            <div class="mb-3"><label class="form-label">Data da Congregação</label><input type="date" class="form-control" name="data_congre"></div>
            <div class="mb-3"><label class="form-label">Data de Nascimento</label><input type="date" class="form-control" name="data_nasc"></div>
            <div class="mb-3">
                <label class="form-label">Departamento</label>
                <select name="departamento_id" class="form-control" required>
                    <option value="">Selecione um departamento</option>
                    <?php while($row = $deptResult->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" name="cadastrar" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Cadastrar Membro</button>
        </form>
    </div>

    <!-- Lista de membros -->
    <div class="card p-3">
        <h5 class="mb-3">Membros Cadastrados</h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Profissão</th>
                    <th>Telefone</th>
                    <th>Cargo</th>
                    <th>Departamento</th>
                </tr>
            </thead>
            <tbody>
                <?php if($membrosResult && $membrosResult->num_rows > 0): ?>
                    <?php while($m = $membrosResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nome']) ?></td>
                            <td><?= htmlspecialchars($m['profissao']) ?></td>
                            <td><?= htmlspecialchars($m['fone']) ?></td>
                            <td><?= htmlspecialchars($m['cargo']) ?></td>
                            <td><?= htmlspecialchars($m['departamento_nome']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhum membro cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
