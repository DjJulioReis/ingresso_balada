<style>
    /* CSS para aplicar as máscaras de cor */
.mask-green {
    position: relative;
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
<?php
session_start();  // Inicia a sessão
include 'db/config.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificando se ocorreu algum erro na conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Consulta ao banco de dados para obter os ingressos do usuário separados por data do evento e nome do evento
$sql = "SELECT q.evento, e.data_evento, e.nome_evento, COUNT(q.id) AS quantidade
        FROM qrcode q
        INNER JOIN eventos e ON q.evento = e.id
        WHERE q.email_cliente = '{$_SESSION['email']}'
        GROUP BY q.evento, e.data_evento, e.nome_evento
        ORDER BY e.data_evento";

$result = $conn->query($sql);

$totalIngressos = 0; // Inicializa a variável para armazenar o total de ingressos vendidos

echo '<div class="container">';
echo '<h2 class="mt-5 mb-4">Relatório de Ingressos</h2>';
echo '<table class="table">';
echo '<thead>';
echo '<tr>';
echo '<th>Nome do Evento</th>';
echo '<th>Quantidade de Ingressos</th>';
echo '<th>Data do Evento</th>';
echo '<th>Ver QR Codes</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

if ($result->num_rows > 0) {
    // Saída dos dados de cada linha
    while($row = $result->fetch_assoc()) {
        // Formatando a data para o padrão brasileiro
        $data_evento_formatada = date('d/m/Y', strtotime($row['data_evento']));

        // Exibição dos dados na tabela
        echo "<tr>";
        echo "<td>{$row['nome_evento']}</td>";
        echo "<td>{$row['quantidade']}</td>";
        echo "<td>{$data_evento_formatada}</td>";
        // Botão para ver QR Codes
        echo "<td><button class='btn btn-primary view-qr-code' data-toggle='modal' data-target='#qr-code-modal-" . $row['evento'] . "'>Ver QR Codes</button></td>";

        echo "</tr>";

        // Div para mostrar QR Codes
        echo "<div class='modal fade' id='qr-code-modal-{$row['evento']}' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'>";
        echo "<div class='modal-dialog' role='document'>";
        echo "<div class='modal-content'>";
        echo "<div class='modal-header'>";
        echo "<h5 class='modal-title' id='exampleModalLabel'>QR Codes de {$row['nome_evento']}</h5>";
        echo "<button type='button' class='close' data-dismiss='modal' aria-label='Fechar'>";
        echo "<span aria-hidden='true'>&times;</span>";
        echo "</button>";
        echo "</div>";
        echo "<div class='modal-body'>";

        // Consulta ao banco de dados para obter os QR codes associados ao evento do cliente atual
        $sql_qr = "SELECT qrcode, status FROM qrcode WHERE evento = '{$row['evento']}' AND email_cliente = '{$_SESSION['email']}'";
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
                echo "<img src='/temp/{$row_qr['qrcode']}.png' class='img-fluid' alt='QR Code'>";
                echo "</div>";
                echo "</div>";
                $counter++;
                if ($counter % 4 == 0) {
                    echo "</div><div class='row'>";
                }
            }
            echo "</div>"; // Fecha a última linha
        } else {
            echo "Nenhum QR Code encontrado para este evento.";
        }

        echo "</div>";
        echo "<div class='modal-footer'>";
        echo "<button type='button' class='btn btn-secondary' data-dismiss='modal'>Fechar</button>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
        echo "</div>";

        // Contagem de ingressos
        $totalIngressos += $row["quantidade"]; // Adiciona a quantidade de ingressos dessa linha ao total
    }
} else {
    echo "<tr><td colspan='4'>Nenhum resultado encontrado</td></tr>";
}

// Exibe a linha com o total de ingressos vendidos
echo "<tr>";
echo "<td colspan='2'><strong>Total de Ingressos Vendidos:</strong></td>";
echo "<td colspan='2'><strong>{$totalIngressos}</strong></td>";
echo "</tr>";

echo '</tbody>';
echo '</table>';
echo '</div>';

$conn->close();
?>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function(){
  $('.view-qr-code').click(function(){
    var cliente = $(this).data('cliente');
    $('#qr-code-modal-' + cliente).modal('show'); // Exibe o modal correspondente ao cliente clicado
  });

  $('.close-qr-code').click(function(){
    $(this).closest('.qr-code-overlay').hide(); // Oculta a div de QR Code quando o botão "Fechar" é clicado
  });
});
</script>
