<?php
// Conexão com o banco
$mysqli = new mysqli("localhost", "root", "", "dadosice3");
if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

// Pega o ID da URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("ID inválido.");
}

// Consulta o testemunho
$stmt = $mysqli->prepare("SELECT * FROM testemunhos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$testemunho = $result->fetch_assoc();

if (!$testemunho) {
    die("Testemunho não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visualizar Testemunho</title>
<style>
body{
  font-family: Arial, sans-serif;
  background:#f5f5f5;
  padding:30px;
}
.container{
  max-width:700px;
  margin:auto;
  background:#fff;
  padding:25px;
  border-radius:8px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
}
h1{
  text-align:center;
}
img{
  max-width:100%;
  height:auto;
  margin-top:15px;
  border-radius:4px;
}
button{
  margin-top:20px;
  padding:12px;
  background:#888;
  color:#fff;
  border:none;
  border-radius:4px;
  cursor:pointer;
  width:100%;
  font-size:16px;
}
button:hover{
  background:#666;
}
p{
  margin-top:10px;
}
</style>
</head>
<body>
<div class="container">
  <h1>Visualizar Testemunho</h1>

  <p><strong>Nome:</strong> <?php echo htmlspecialchars($testemunho['nome']); ?></p>
  <p><strong>Igreja:</strong> <?php echo htmlspecialchars($testemunho['igreja']); ?></p>
  <p><strong>Data:</strong> <?php echo htmlspecialchars($testemunho['data']); ?></p>
  <p><strong>Testemunho:</strong><br><?php echo nl2br(htmlspecialchars($testemunho['testemunho'])); ?></p>

  <?php if (!empty($testemunho['imagem'])): ?>
    <img src="uploads/<?php echo htmlspecialchars($testemunho['imagem']); ?>" alt="Imagem do Testemunho">
  <?php endif; ?>

  <button onclick="history.back()">Voltar</button>
</div>
</body>
</html>
