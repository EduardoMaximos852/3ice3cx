<?php
// NUNCA coloque espaços/linhas antes do <?php
session_start();

// Se já estiver logado, vai direto pro painel
if (isset($_SESSION['usuario'])) {
    header("Location: painel.php");
    exit;
}

$host="localhost"; $user="root"; $pass=""; $db="dadosice3";
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) die("Erro de conexão: ".$conn->connect_error);

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---- LOGIN ----
    if (isset($_POST['login'])) {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $stmt = $conn->prepare("SELECT id, nome, email, senha, nivel FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $u = $res->fetch_assoc();
            if (password_verify($senha, $u['senha'])) {
                $_SESSION['usuario'] = [
                    'id'    => (int)$u['id'],
                    'nome'  => $u['nome'],
                    'nivel' => (int)$u['nivel']
                ];
                header("Location: painel.php");
                exit;
            } else {
                $msg = "Senha incorreta.";
            }
        } else {
            $msg = "Usuário não encontrado.";
        }
    }

    // ---- CADASTRO ----
    if (isset($_POST['cadastrar'])) {
        $nome  = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $nivel = (int)($_POST['nivel'] ?? 1); // 1, 2 ou 3

        if ($nome === '' || $email === '' || $senha === '') {
            $msg = "Preencha todos os campos.";
        } else {
            // Verifica duplicidade
            $stmt = $conn->prepare("SELECT id FROM admin WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $msg = "Email já cadastrado.";
            } else {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO admin (nome,email,senha,nivel) VALUES (?,?,?,?)");
                $stmt->bind_param("sssi", $nome,$email,$hash,$nivel);
                $stmt->execute();

                // Loga automaticamente após cadastro
                $_SESSION['usuario'] = [
                    'id'    => $stmt->insert_id,
                    'nome'  => $nome,
                    'nivel' => $nivel
                ];
                header("Location: painel.php");
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Admin • Login</title>
<style>
body { font-family: Arial; background:#e6f0fa; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.box { background:#fff; width:420px; padding:28px; border-radius:14px; box-shadow:0 10px 30px rgba(0,0,0,.12); }
.logo { text-align:center; margin-bottom:10px; }
.logo img { height:80px; }
h2 { text-align:center; color:#0d3b66; margin:10px 0 20px; }
.tabs { display:flex; gap:8px; margin-bottom:16px; }
.tabs button { flex:1; padding:10px; border:none; border-radius:8px; background:#f0f4fb; color:#0d3b66; cursor:pointer; font-weight:bold; }
.tabs button.active { background:#0d3b66; color:#fff; }
.form { display:none; }
.form.active { display:block; }
input, select { width:100%; padding:10px; margin:6px 0 14px; border:1px solid #cfd6e4; border-radius:8px; }
button.submit { width:100%; padding:12px; border:none; border-radius:10px; background:#0d3b66; color:#fff; font-weight:bold; cursor:pointer; }
button.submit:hover { background:#2a5caa; }
.msg { text-align:center; color:#c0392b; font-weight:bold; margin-bottom:8px; }
</style>
<script>
function tab(id){
  document.querySelectorAll('.form').forEach(f=>f.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  document.querySelectorAll('.tabs button').forEach(b=>b.classList.remove('active'));
  document.querySelector('[data-tab="'+id+'"]').classList.add('active');
}
</script>
</head>
<body>
  <div class="box">
    <div class="logo"><img src="assets/logo3ice.png" alt="Logo"></div>
    <h2>Administração</h2>
    <?php if($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <div class="tabs">
      <button type="button" class="active" data-tab="login" onclick="tab('login')">Login</button>
      <button type="button" data-tab="cadastro" onclick="tab('cadastro')">Cadastrar</button>
    </div>

    <!-- LOGIN -->
    <form method="post" id="login" class="form active" autocomplete="off">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button class="submit" type="submit" name="login">Entrar</button>
    </form>

    <!-- CADASTRO -->
    <form method="post" id="cadastro" class="form" autocomplete="off">
      <input type="text" name="nome" placeholder="Nome completo" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <select name="nivel" required>
        <option value="1">Visualizador (nível 1)</option>
        <option value="2">Cadastrador (nível 2)</option>
        <option value="3">Admin Total (nível 3)</option>
      </select>
      <button class="submit" type="submit" name="cadastrar">Cadastrar</button>
    </form>
  </div>
</body>
</html>
