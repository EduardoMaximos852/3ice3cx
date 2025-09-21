<?php
include 'conexao.php';

if(isset($_POST['submit'])) {
    $titulo       = mysqli_real_escape_string($conn, $_POST['titulo']);
    $descricao    = mysqli_real_escape_string($conn, $_POST['descricao']);
    $data_evento  = mysqli_real_escape_string($conn, $_POST['data_evento']);

    $pasta = 'uploads/';
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);

    $imagem_capa_nome = null;

    if(isset($_FILES['imagem_capa']) && $_FILES['imagem_capa']['error'] == 0) {
        $arquivo_tmp   = $_FILES['imagem_capa']['tmp_name'];
        $nome_arquivo  = $_FILES['imagem_capa']['name'];
        $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
        $ext_permitidas = ['jpg','jpeg','png','gif'];

        if(in_array($extensao, $ext_permitidas)) {
            $nome_novo = uniqid() . "." . $extensao;
            $caminho_final = $pasta . $nome_novo;
            if(move_uploaded_file($arquivo_tmp, $caminho_final)) {
                $imagem_capa_nome = $nome_novo; // grava apenas o nome do arquivo no DB
            }
        }
    }

    if($imagem_capa_nome) {
        $sql = "INSERT INTO eventos (titulo, descricao, data_evento, imagem_capa) 
                VALUES ('$titulo','$descricao','$data_evento','$imagem_capa_nome')";
    } else {
        $sql = "INSERT INTO eventos (titulo, descricao, data_evento) 
                VALUES ('$titulo','$descricao','$data_evento')";
    }

    if(mysqli_query($conn, $sql)){
        $mensagem = "<p class='sucesso'>Evento cadastrado com sucesso!</p>";
    } else {
        $mensagem = "<p class='erro'>Erro ao cadastrar evento: ".mysqli_error($conn)."</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Eventos</title>
<style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; margin:0; padding:0; display:flex; justify-content:center; align-items:center; height:100vh; }
    .container { background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:400px; }
    h2 { text-align:center; color:#333; margin-bottom:20px; }
    label { display:block; margin-top:15px; font-weight:600; color:#555; }
    input[type="text"], input[type="date"], textarea, input[type="file"] {
        width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;
    }
    textarea { resize: vertical; height:100px; }
    input[type="submit"], .btn-voltar {
        width:100%; padding:12px; background:#007BFF; border:none; color:#fff; font-size:16px; border-radius:8px; margin-top:20px;
        cursor:pointer; transition: background 0.3s;
    }
    input[type="submit"]:hover, .btn-voltar:hover { background:#0056b3; }
    .btn-voltar { text-decoration:none; display:inline-block; text-align:center; line-height:1.5; }
    .sucesso { color:green; margin-top:15px; text-align:center; }
    .erro { color:red; margin-top:15px; text-align:center; }
</style>
</head>
<body>
<div class="container">
    <h2>Cadastro de Evento</h2>
    <?php if(isset($mensagem)) echo $mensagem; ?>
    <form action="cadastro_eventos.php" method="post" enctype="multipart/form-data">
        <label>Título:</label>
        <input type="text" name="titulo" placeholder="Digite o título do evento" required>

        <label>Descrição:</label>
        <textarea name="descricao" placeholder="Digite a descrição do evento" required></textarea>

        <label>Data do Evento:</label>
        <input type="date" name="data_evento" required>

        <label>Imagem Capa:</label>
        <input type="file" name="imagem_capa" accept="image/*">

        <input type="submit" name="submit" value="Cadastrar Evento">
    </form>

    <!-- Botão voltar -->
    <a href="painel.php" class="btn-voltar">← Voltar</a>
</div>
</body>
</html>
