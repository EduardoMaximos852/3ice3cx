<?php
include("conexao.php");

// Buscar visitas
$sql = "SELECT * FROM visitas ORDER BY data DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Visualizar Visitas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 20px;
    }
    h2 {
      color: #333;
      margin-bottom: 20px;
    }
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .data {
      font-size: 1.1em;
      font-weight: bold;
      color: #007BFF;
    }
    .descricao {
      margin: 10px 0;
      font-size: 1em;
      color: #555;
    }
    .cor {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.9em;
      color: white;
    }
    .acoes {
      margin-top: 15px;
    }
    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      color: white;
      margin-right: 5px;
    }
    .editar { background: #28a745; }
    .deletar { background: #dc3545; }
    .voltar { background: #6c757d; display: inline-block; margin-top: 20px; }
  </style>
</head>
<body>

  <h2>📅 Visualizar Visitas</h2>

  <div class="container">
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        // Definir cor do marcador
        $corFundo = "#007BFF"; // padrão azul
        if ($row["cor"] == "amarelo") $corFundo = "#FFC107";
        if ($row["cor"] == "vermelho") $corFundo = "#DC3545";
        if ($row["cor"] == "verde") $corFundo = "#28A745";

        echo "<div class='card'>";
        echo "<div class='data'>📆 " . date("d/m/Y", strtotime($row["data"])) . "</div>";
        echo "<div class='descricao'>" . $row["descricao"] . "</div>";
        echo "<div class='cor' style='background:$corFundo'>" . ucfirst($row["cor"]) . "</div>";

        echo "<div class='acoes'>
                <a class='btn editar' href='editar_visita.php?id=" . $row["id"] . "'>Editar</a>
                <a class='btn deletar' href='deletar_visita.php?id=" . $row["id"] . "' onclick=\"return confirm('Deseja realmente deletar esta visita?');\">Deletar</a>
              </div>";
        echo "</div>";
      }
    } else {
      echo "<p>Nenhuma visita cadastrada ainda.</p>";
    }
    ?>
  </div>

  <a class="btn voltar" href="painel.php">⬅ Voltar ao Painel</a>

</body>
</html>
