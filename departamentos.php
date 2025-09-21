<?php
include 'conexao.php';

// Lógica para cadastro
if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome']);

    if ($nome == "") {
        $erro = "O nome do departamento não pode estar vazio.";
    } else {
        // Verifica se já existe
        $check = $conn->prepare("SELECT id FROM departamentos WHERE nome = ?");
        $check->bind_param("s", $nome);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $erro = "Já existe um departamento com esse nome!";
        } else {
            $stmt = $conn->prepare("INSERT INTO departamentos (nome) VALUES (?)");
            $stmt->bind_param("s", $nome);

            if ($stmt->execute()) {
                $msg = "✅ Departamento cadastrado com sucesso!";
            } else {
                $erro = "❌ Erro ao cadastrar: " . $conn->error;
            }
        }
    }
}

// Buscar lista de departamentos
$departamentos = $conn->query("SELECT * FROM departamentos ORDER BY nome ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Departamentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }
        .card {
            border-radius: 15px;
            border: none;
        }
        .card-header {
            background: #0d6efd;
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .table th {
            background: #f1f1f1;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="painel.php"><i class="fas fa-church"></i> Painel de Controle</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row g-4">
            <!-- FORMULÁRIO -->
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header">
                        <i class="fas fa-plus-circle"></i> Cadastrar Departamento
                    </div>
                    <div class="card-body">
                        <?php if (isset($msg)): ?>
                            <div class="alert alert-success"><?= $msg ?></div>
                        <?php endif; ?>
                        <?php if (isset($erro)): ?>
                            <div class="alert alert-danger"><?= $erro ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome do Departamento</label>
                                <input type="text" name="nome" id="nome" class="form-control" placeholder="Digite o nome" required>
                            </div>
                            <button type="submit" name="cadastrar" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Salvar
                            </button>
                            <a href="painel.php" class="btn btn-secondary mt-2 w-100">
                                <i class="fas fa-arrow-left"></i> Voltar ao Painel
                            </a>
                        </form>
                    </div>
                </div>
            </div>

            <!-- LISTA DE DEPARTAMENTOS -->
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header">
                        <i class="fas fa-list"></i> Departamentos Cadastrados
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($d = $departamentos->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $d['id'] ?></td>
                                        <td><?= htmlspecialchars($d['nome']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
