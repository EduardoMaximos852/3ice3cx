<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$nome  = $_SESSION['usuario']['nome'];
$nivel = $_SESSION['usuario']['nivel']; // 1=visualiza, 2=cadastra, 3=admin
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f4f6f9; }
header { display:flex; align-items:center; justify-content:space-between; background:#0d3b66; color:#fff; padding:15px 30px; border-bottom:4px solid #2a5caa; }
header .left { display:flex; align-items:center; gap:16px; }
header img { height:100px; }
header h1 { margin:0; font-size:26px; }
header p { margin:0; font-size:14px; opacity:.95; }
header .right a { color:#fff; text-decoration:none; font-weight:bold; margin-left:14px; }

.container { padding:28px; display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:20px; }
.card { background:#fff; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.1); padding:18px; text-align:center; transition:.25s; }
.card:hover { transform:translateY(-4px); box-shadow:0 6px 16px rgba(0,0,0,.15); }
.card i { font-size:38px; color:#0d3b66; margin-bottom:10px; }
.card h3 { margin:6px 0 12px; color:#0d3b66; }
.card a { display:block; margin:6px 0; padding:8px 14px; background:#0d3b66; color:#fff; text-decoration:none; border-radius:8px; font-size:14px; }
.card a:hover { background:#2a5caa; }
</style>
</head>
<body>

<header>
  <div class="left">
    <img src="assets/logo3ice.png" alt="Logo">
    <div>
      <h1>Painel Administrativo</h1>
      <p>Bem-vindo, <?= htmlspecialchars($nome) ?> (Nível <?= (int)$nivel ?>)</p>
    </div>
  </div>
  <div class="right">
    <?php if ($nivel >= 3): ?>
      <a href="admin.php"><i class="fa-solid fa-user-shield"></i> Gerenciar Admins</a>
    <?php endif; ?>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
  </div>

  
</header>

<div class="container">

  <!-- Membros -->
  <div class="card">
    <i class="fa-solid fa-users"></i>
    <h3>Membros</h3>
    <?php if($nivel >= 1): ?><a href="membros.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_membro.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_membros.php">Admin</a><?php endif; ?>
  </div>

  <!-- Departamentos -->
  <div class="card">
    <i class="fa-solid fa-building"></i>
    <h3>Departamentos</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_departamentos.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="departamentos.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_departamentos.php">Admin</a><?php endif; ?>
  </div>

  <!-- Eventos -->
  <div class="card">
    <i class="fa-solid fa-calendar-days"></i>
    <h3>Eventos</h3>
    <?php if($nivel >= 1): ?><a href="vizualizar_eventos.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_eventos.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_eventos.php">Admin</a><?php endif; ?>
  </div>

  <!-- Pregações -->
  <div class="card">
    <i class="fa-solid fa-book-bible"></i>
    <h3>Prega&ccedil;&otilde;es</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_pregacoes.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_pregacao.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_pregacoes.php">Admin</a><?php endif; ?>
  </div>

  <!-- Pastores -->
  <div class="card">
    <i class="fa-solid fa-person-praying"></i>
    <h3>Pastores</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_pastores.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_pastores.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_pastores.php">Admin</a><?php endif; ?>
  </div>

  <!-- Bíblia -->
  <div class="card">
    <i class="fa-solid fa-book"></i>
    <h3>Bíblia</h3>
    <?php if($nivel >= 1): ?><a href="biblia.php">Visualizar</a><?php endif; ?>
  </div>

  <!-- Visitas -->
  <div class="card">
    <i class="fa-solid fa-handshake"></i>
    <h3>Visitas</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_visitas.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_visitas.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_visitas.php">Admin</a><?php endif; ?>
  </div>

  <!-- Galeria -->
  <div class="card">
    <i class="fa-solid fa-image"></i>
    <h3>Galeria</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_galeria.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_galeria.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_galeria.php">Admin</a><?php endif; ?>
  </div>

  <!-- Calendário -->
  <div class="card">
    <i class="fa-solid fa-calendar-check"></i>
    <h3>Calendário</h3>
    <?php if($nivel >= 1): ?><a href="calendario.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_compromisso.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_calendario.php">Admin</a><?php endif; ?>
  </div>

    
   <!-- Botão Devocional -->
  <div class="card">
    <i class="fa-solid fa-book"></i>
    <h3>Devocional Diário</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_devocional.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_devocional.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_devocionais.php">Admin</a><?php endif; ?>
</div>

<!-- Botão Estudo Biblico -->
<div class="card">
  <i class="fa-solid fa-chalkboard-user"></i>
  <h3>Estudos Bíblico</h3>
  <?php if($nivel >= 1): ?><a href="visualizar_estudo.php">Visualizar</a><?php endif; ?>
  <?php if($nivel >= 2): ?><a href="cadastrar_estudo.php">Cadastrar</a><?php endif; ?>
  <?php if($nivel >= 3): ?><a href="gerenciar_devocionais.php">Admin</a><?php endif; ?>
  </div>
  
  <!-- Botão Testemunhos -->
   <div class="card">
    <i class="fa-solid fa-microphone"></i>
    <h3>Testemunhos</h3>
    <?php if($nivel >= 1): ?><a href="visualizar_testemunho.php">Visualizar</a><?php endif; ?>
    <?php if($nivel >= 2): ?><a href="cadastro_testemunho.php">Cadastrar</a><?php endif; ?>
    <?php if($nivel >= 3): ?><a href="gerenciar_testemunhos.php">Admin</a><?php endif; ?>
   </div>
    
   <!-- Botão Galeria de Fotos -->
    <div class="card">
      <i class="fa-solid fa-camera"></i>
      <h3>Galeria de Fotos</h3>
      <?php if($nivel >= 1): ?><a href="lista_fotos.php">Visualizar</a><?php endif; ?>
      <?php if($nivel >= 2): ?><a href="upload_foto.php">Cadastrar</a><?php endif; ?>
      <?php if($nivel >= 3): ?><a href="gerenciar_fotos.php">Admin</a><?php endif; ?>
    </div>


</body>
</html>
