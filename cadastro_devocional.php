<?php
session_start();
include 'conexao.php';

// Mensagem padrão
$msg = "";

// Cadastro de devocional
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dia_semana = $_POST['dia_semana'] ?? '';
    $data = $_POST['data'] ?? '';
    $texto = $_POST['texto'] ?? '';
    $referencias = $_POST['referencias'] ?? '';

    if (!empty($dia_semana) && !empty($data) && !empty($texto)) {
        $stmt = $conn->prepare("INSERT INTO devocionais (dia_semana, data, texto, referencias) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $dia_semana, $data, $texto, $referencias);

        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success'>✅ Devocional cadastrado com sucesso!</div>";
        } else {
            $msg = "<div class='alert alert-danger'>❌ Erro: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $msg = "<div class='alert alert-warning'>⚠️ Preencha todos os campos obrigatórios.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Devocional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">📖 Cadastro de Devocional</h2>

    <?php if (!empty($msg)) echo $msg; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Dia da Semana</label>
            <select name="dia_semana" class="form-select" required>
                <option value="">Selecione</option>
                <option>Segunda</option>
                <option>Terça</option>
                <option>Quarta</option>
                <option>Quinta</option>
                <option>Sexta</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Data</label>
            <input type="date" name="data" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Texto Devocional</label>
            <textarea name="texto" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Referências Bíblicas</label>
            <input type="text" name="referencias" class="form-control" placeholder="Ex: João 3:16">
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="painel.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>
</body>
</html>
