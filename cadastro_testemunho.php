<?php
// Conexão com o banco de dados
$mysqli = new mysqli("localhost", "root", "", "dadosice3"); // banco atualizado
if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

// Mensagem de retorno
$mensagem = "";

// Processamento do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome       = trim($_POST['nome'] ?? '');
    $igreja     = trim($_POST['igreja'] ?? '');
    $data       = $_POST['data'] ?? date('Y-m-d');
    $testemunho = trim($_POST['testemunho'] ?? '');
    $imagemPath = null;

    if ($nome === '' || $igreja === '' || $testemunho === '') {
        $mensagem = "<p style='color:red'>Preencha todos os campos obrigatórios.</p>";
    } else {
        // Upload da imagem (opcional)
        if (!empty($_FILES['imagem']['name'])) {
            $nomeArquivo = time() . '_' . basename($_FILES['imagem']['name']);
            $destino     = __DIR__ . "/uploads/" . $nomeArquivo;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $imagemPath = $nomeArquivo;
            } else {
                $mensagem = "<p style='color:red'>Falha no upload da imagem.</p>";
            }
        }

        // Inserção no banco se não houve erro de upload
        if ($mensagem === "") {
            $stmt = $mysqli->prepare(
                "INSERT INTO testemunhos (nome, igreja, data, imagem, testemunho)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $nome, $igreja, $data, $imagemPath, $testemunho);
            $ok = $stmt->execute();

            if ($ok) {
                $mensagem = "<p style='color:green'>Testemunho cadastrado com sucesso! ID: {$stmt->insert_id}</p>";
            } else {
                $mensagem = "<p style='color:red'>Erro ao salvar: {$stmt->error}</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Testemunho</title>
<style>
body{
  font-family: Arial, sans-serif;
  background: #f5f5f5;
  padding: 30px;
}
.container{
  max-width: 600px;
  margin: auto;
  background: #fff;
  padding: 25px;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
label{display:block;margin-top:15px;font-weight:bold;}
input[type=text],input[type=date],textarea,input[type=file]{
  width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:4px;
}
textarea{resize:vertical;min-height:120px;}
button{
  margin-top:20px;padding:12px;background:#4CAF50;color:#fff;border:none;border-radius:4px;
  cursor:pointer;width:100%;font-size:16px;
}
button:hover{background:#45a049;}
button.voltar{
  background:#888;
}
button.voltar:hover{
  background:#666;
}
.msg{
  margin-top:15px;
  font-weight:bold;
}
</style>
</head>
<body>
<div class="container">
  <h1>Cadastro de Testemunho</h1>

  <!-- Mensagem de retorno -->
  <?php if ($mensagem) echo "<div class='msg'>{$mensagem}</div>"; ?>

  <!-- Formulário -->
  <form action="" method="POST" enctype="multipart/form-data">
    <label for="nome">Nome*</label>
    <input type="text" id="nome" name="nome" required>

    <label for="igreja">Igreja*</label>
    <input type="text" id="igreja" name="igreja" required>

    <label for="data">Data*</label>
    <input type="date" id="data" name="data" required value="<?php echo date('Y-m-d'); ?>">

    <label for="imagem">Imagem (opcional)</label>
    <input type="file" id="imagem" name="imagem" accept="image/*">

    <label for="testemunho">Testemunho*</label>
    <textarea id="testemunho" name="testemunho" required></textarea>

    <button type="submit">Cadastrar</button>
  </form>

  <!-- Botão voltar -->
  <form action="painel.php" method="get">
    <button type="submit" class="voltar">Voltar</button>
  </form>
</div>
</body>
</html>
