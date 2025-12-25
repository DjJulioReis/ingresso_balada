<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Relatório de Ingressos</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .modal-dialog {
      max-width: 90%;
    }
    .mask-green {
    position: relative;
    }
    .col-md-3{
        padding:10px;
    }
    
    .mask-green::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 255, 0, 0.3); /* Verde */
    }
    
    .mask-yellow {
        position: relative;
    }
    
    .mask-yellow::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 0, 0.3); /* Amarelo */
    }

  </style>
</head>
<body>
  <div class="container">
    <h1 class="mt-5 mb-4">Relatório de Ingressos</h1>
    <table class="table">
      <thead>
        <tr>
          <th>Cliente</th>
          <th>Quantidade de Ingressos</th>
          <th>Evento</th>
          <th>Email/Telefone</th>
          <th>Ver QR Codes</th>
        </tr>
      </thead>
      <tbody id="table-body">
        <!-- Conteúdo da tabela será inserido aqui via PHP -->
<?php
include 'db/config.php';

// Conectando ao banco de dados
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verificando se ocorreu algum erro na conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Consulta ao banco de dados para obter a quantidade de ingressos por cliente
$sql = "SELECT 
    COALESCE(c.nome, q.usuario) AS cliente, 
    q.usuario AS identificador, 
    GROUP_CONCAT(DISTINCT e.nome_evento ORDER BY q.evento SEPARATOR ', ') AS eventos,
    COALESCE(c.email, q.email_cliente) AS email_telefone, 
    COUNT(q.id) AS quantidade 
FROM 
    qrcode q 
LEFT JOIN 
    clientes c ON c.telefone = q.usuario OR c.email = q.email_cliente
LEFT JOIN
    eventos e ON q.evento = e.id
GROUP BY 
    cliente, identificador, email_telefone;";

$result = $conn->query($sql);

$totalIngressos = 0; // Inicializa a variável para armazenar o total de ingressos vendidos

if ($result->num_rows > 0) {
    // Saída dos dados de cada linha
    while($row = $result->fetch_assoc()) {
        // Exibição dos dados na tabela
        echo "<tr><td>" . $row["cliente"] . "</td><td>" . $row["quantidade"]. "</td><td>" . $row["eventos"]. "</td><td>" . ($row["email_telefone"] ? $row["email_telefone"] : " - ") . "</td>";
        
        // Botão para ver QR Codes
        echo "<td><button class='btn btn-primary view-qr-code' data-toggle='modal' data-target='#qr-code-modal-" . $row["identificador"] . "'>Ver QR Codes</button></td></tr>";

        // Div para mostrar QR Codes
        echo "<div class='modal fade' id='qr-code-modal-" . $row["identificador"] . "' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>";
        echo "<div class='modal-dialog' role='document'>";
        echo "<div class='modal-content'>";
        echo "<div class='modal-header'>";
        echo "<h5 class='modal-title' id='exampleModalLabel'>QR Codes de " . $row["cliente"] . "</h5>";
        echo "<button type='button' class='close' data-dismiss='modal' aria-label='Fechar'>";
        echo "<span aria-hidden='true'>&times;</span>";
        echo "</button>";
        echo "</div>";
        echo "<div class='modal-body'>";
        
        // Consulta ao banco de dados para obter os QR codes associados ao cliente
        $sql_qr = "SELECT qrcode, status FROM qrcode WHERE usuario = '" . $row["identificador"] . "'";
        $result_qr = $conn->query($sql_qr);
        if ($result_qr->num_rows > 0) {
            // Exibe as imagens dos QR codes em grupos de quatro por linha
            $counter = 0;
            echo "<div class='row'>";
            while ($row_qr = $result_qr->fetch_assoc()) {
                $status = $row_qr["status"];
                $mask_class = $status == 'ativo' ? 'mask-green' : 'mask-yellow';
                echo "<div class='col-md-3'>";
                echo "<div class='qr-code-img $mask_class'>";
                echo "<img src='/temp/" . $row_qr["qrcode"] . ".png' class='img-fluid' alt='QR Code'>";
                echo "</div>";
                echo "</div>";
                $counter++;
                if ($counter % 4 == 0) {
                    echo "</div><div class='row'>";
                }
            }
            echo "</div>"; // Fecha a última linha
        } else {
            echo "Nenhum QR Code encontrado.";
        }
        echo "</div>";
        echo "<div class='modal-footer'>";
        echo "<button type='button' class='btn btn-secondary' data-dismiss='modal'>Fechar</button>";
        echo "</div></div></div></div>";

        // Contagem de ingressos
        $totalIngressos += $row["quantidade"]; // Adiciona a quantidade de ingressos dessa linha ao total
    }
} else {
    echo "<tr><td colspan='5'>Nenhum resultado encontrado</td></tr>";
}

// Exibe a linha com o total de ingressos vendidos
echo "<tr><td colspan='2'><strong>Total de Ingressos Vendidos:</strong></td><td colspan='3'><strong>$totalIngressos</strong></td></tr>";

$conn->close();
?>

      </tbody>
    </table>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <script>
  $(document).ready(function(){
    $('.view-qr-code').click(function(){
      var cliente = $(this).data('cliente');
      $('.qr-code-overlay').hide(); // Oculta todas as divs de QR Code
      $('#qr-code-' + cliente).show(); // Exibe a div de QR Code correspondente ao cliente clicado
    });

    $('.close-qr-code').click(function(){
      $(this).closest('.qr-code-overlay').hide(); // Oculta a div de QR Code quando o botão "Fechar" é clicado
    });
  });
</script>
</body>
</html>
