<?php
session_start();
include 'conexao.php';

// Verifica se a conexão com o banco de dados foi bem-sucedida
if ($conexao->connect_error) {
  die("FALHA NA CONEXÃO: " . $conexao->connect_error);
}

// Busca os dados para os dropdowns, com verificação de erro
$sqlClientes = "SELECT idCliente, nome FROM Cliente ORDER BY nome";
$resultadoClientes = $conexao->query($sqlClientes) or die("ERRO NA CONSULTA DE CLIENTES: " . $conexao->error);

$sqlVeiculos = "SELECT idVeiculo, modelo, placa FROM Veiculo ORDER BY modelo";
$resultadoVeiculos = $conexao->query($sqlVeiculos) or die("ERRO NA CONSULTA DE VEÍCULOS: " . $conexao->error);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta charset="utf-8" />
  <link rel="stylesheet" href="globals.css" />
  <link rel="stylesheet" href="css/ordensServico.css" />
</head>

<body>
  <?php include 'header.php'; ?>

  <div class="frame">
    <div class="form-container">
      <h1>Nova Ordem de Serviço</h1>
      <form action="cadastraOrdemBanco.php" method="post" class="order-form">



        <label for="veiculo">Veículo:</label>
        <select name="idVeiculo" id="veiculo" required>
          <option value="">Selecione...</option>
          <?php
          while ($veiculo = $resultadoVeiculos->fetch_assoc()) {
            echo '<option value="' . $veiculo['idVeiculo'] . '">' . htmlspecialchars($veiculo['modelo'] . ' - ' . $veiculo['placa']) . '</option>';
          }
          ?>
        </select>

        <label for="dataFechamento">Data de Fechamento:</label>
        <input type="date" id="dataFechamento" name="dataFechamento">

        <label for="ordem">id da Ordem:</label>
        <input type="number" id="ordem" name="ordem" required>

        <button type="submit" class="botao-enviar">Criar Ordem</button>
      </form>
    </div>

    <div class="table-container">
      <h2>Ordens de Serviço Abertas</h2>
      <?php
      // Lógica para buscar e exibir os dados da tabela
      $sqlOrdens = "SELECT data_abertura, data_fechamento, ordem FROM OrdemServico";
      $resultadoOrdens = $conexao->query($sqlOrdens) or die("ERRO NA CONSULTA DE ORDENS DE SERVIÇO: " . $conexao->error);

      if ($resultadoOrdens->num_rows > 0) {
        echo "<table>
                        <thead>
                            <tr>
                                <th>Data de Abertura</th>
                                <th>Data de Fechamento</th>
                                <th>Ordem</th>
                            </tr>
                        </thead>
                        <tbody>";
        while ($row = $resultadoOrdens->fetch_assoc()) {
          echo '<tr>
                            <td>' . htmlspecialchars($row['data_abertura']) . '</td>
                            <td>' . htmlspecialchars($row['data_fechamento']) . '</td>
                            <td>' . htmlspecialchars($row['ordem']) . '</td>
                          </tr>';
        }
        echo "  </tbody>
                      </table>";
      } else {
        echo "<p>Nenhuma ordem de serviço encontrada.</p>";
      }
      ?>
    </div>
  </div>
</body>

</html>
