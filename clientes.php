<!DOCTYPE html>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta charset="utf-8" />
  <link rel="stylesheet" href="globals.css" />
  <link rel="stylesheet" href="css/clientes.css" />
</head>

<body>
  <div class="frame">
    <?php include 'header.php'; ?>

    <form method="post" action="cadastraClienteBanco.php">
      <input type="text" class="input-nome" name="nome">
      </input>
      <input type="text" class="input-email" name="email"></input>
      <div class="botao-enviar"></div>
      <div class="text-wrapper-11">Nome:</div>
      <div class="text-wrapper-12">Email:</div>
      <input class="input-nome-2" name="modelo"></input>
      <input type="text" class="input-email-2" name="placa"></input>
      <div class="text-wrapper-13">Modelo do veículo</div>
      <div class="text-wrapper-14">Placa</div>
      <button type="submit" class="text-wrapper-15">Enviar</button>


    </form>
    <div class="text-wrapper-16">Cadastro de clientes:</div>
    <div class="rectangle-2">
      <?php
      // Script tabela clientes
      session_start();
      include 'conexao.php';
      $tabela = 'Cliente';

      $sql = "SELECT nome, email FROM $tabela";
      $resultado = $conexao->query($sql);

      if ($resultado->num_rows == true) {

        echo "
        <table>
          <tr>
        <th>Cliente</th>
        <th>Email</th>
        
        ";
        while ($row = $resultado->fetch_assoc()) {

          echo '<tr>';
          echo '<td>' . $row['nome'] . '</td>';
          echo '<td>' . $row['email'] . '</td>';
          echo '</tr>';
        }
        echo '</table>';
      }

      ?>

    </div>
  </div>
</body>

</html>
