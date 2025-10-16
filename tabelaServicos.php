<?php
session_start();
include_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta charset="utf-8" />
  <link rel="stylesheet" href="globals.css" />
  <link rel="stylesheet" href="css/tabelaServicos.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <div class="frame">
    <h1 class="text-wrapper">Serviços</h1>

    <div class="main-content">
      <div class="form-container">
        <form method="post" action="cadastraServicoBanco.php" class="service-form">
          <label for="nome-servico" class="label-nome">Nome:</label>
          <input type="text" id="nome-servico" class="input-nome" name="nomeServico" required>

          <label for="preco" class="label-preco">Preço unitário:</label>
          <input type="text" id="preco" class="input-preco" name="precoUnitario" required>

          <label for="descricao" class="label-descricao">Descrição:</label>
          <input type="text" id="descricao" class="input-descricao" name="descricao">

          <button type="submit" class="botao-enviar">Criar serviço</button>
        </form>
      </div>

      <div class="table-container">
        <h2>Serviços Cadastrados</h2>
        <?php
        $tabela = 'Servico';
        $sql = "SELECT nomeServico, precoUnitario, descricao FROM $tabela";
        $resultado = $conexao->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
          echo "<table>";
          echo "<thead>";
          echo "<tr>
                            <th> Nome do Serviço </th>
                            <th> Preço unitário </th>
                            <th> Descrição </th>
                          </tr>";
          echo "</thead>";
          echo "<tbody>";
          while ($row = $resultado->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['nomeServico']) . '</td>';
            echo '<td>' . htmlspecialchars($row['precoUnitario']) . '</td>';
            echo '<td>' . htmlspecialchars($row['descricao']) . '</td>';
            echo '</tr>';
          }
          echo "</tbody>";
          echo '</table>';
        } else {
          echo "<p>Nenhum serviço cadastrado.</p>";
        }
        ?>
      </div>
    </div>
  </div>
</body>

</html>
