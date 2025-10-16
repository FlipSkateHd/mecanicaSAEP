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
  <link rel="stylesheet" href="css/tabelaVeiculos.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <div class="frame">
    <h1 class="main-title">Veículos da Mecânica</h1>

    <div class="table-container">
      <?php
      $sql = "SELECT modelo, placa, idOrdemServico FROM Veiculo";
      $resultado = $conexao->query($sql);

      if ($resultado && $resultado->num_rows > 0) {
        echo "<table>
                        <thead>
                            <tr>
                                <th>Modelo</th>
                                <th>Placa</th>
                                <th>Ordem</th>
                            </tr>
                        </thead>
                        <tbody>";

        while ($row = $resultado->fetch_assoc()) {
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['modelo']) . '</td>';
          echo '<td>' . htmlspecialchars($row['placa']) . '</td>';
          echo '<td>' . htmlspecialchars($row['idOrdemServico']) . '</td>';
          echo '</tr>';
        }

        echo "  </tbody>
                      </table>";
      } else {
        echo "<p>Nenhum veículo encontrado.</p>";
      }
      ?>
    </div>
  </div>
</body>

</html>
