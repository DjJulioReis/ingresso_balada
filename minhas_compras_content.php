<style>
      .historico-compra {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        border: 1px solid #ddd; /* Adicione uma borda para separar as compras */
        padding: 10px;
    }

    .historico-compra img {
        max-height: 200px;
        margin-right: 20px;
    }

    .historico-compra-info {
        display: flex;
        flex-direction: column;
        flex-grow: 1; /* Adiciona crescimento flexível para ocupar o espaço restante */
    }

    .historico-compra p {
        margin: 5px 0; /* Adicione um pequeno espaço entre os itens */
    }

    .label {
        font-weight: bold;
        color: #333; /* Cor padrão para os rótulos */
    }

    .data {
        color: blue; /* Cor para os rótulos de data */
    }

    .valor {
        color: green; /* Cor para os rótulos de valor */
    }

    /* Adicione outras classes e cores conforme necessário */

    .status {
        margin-left: auto; /* Move o status para a direita */
    }

    .botoes {
        display: flex;
        justify-content: flex-end; /* Alinhar os botões à direita */
    }

    .botao {
        margin-left: 10px; /* Adicionar margem entre os botões */
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        background-color: #007bff; /* Cor de fundo padrão para o botão */
        color: white; /* Cor do texto do botão */
    }

    .botao:hover {
        background-color: #0056b3; /* Cor de fundo ao passar o mouse */
    }

    .status-aguardando {
        background-color: orange;
    }

    .status-liberado {
        background-color: green;
    }

    .status-cancelado {
        background-color: red;
    }
</style>

<h3>Minhas Compras</h3>
<?php
session_start();  // Inicia a sessão
include('db/config.php');

if (!isset($_SESSION['email'])) {
    die('A variável de sessão "email" não está definida.');
}

$email = $_SESSION['email'];
$sql = "SELECT * FROM clientes WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die('Erro na consulta SQL: ' . mysqli_error($conn));
}

$infoCliente = mysqli_fetch_assoc($result);

$sql = "SELECT hc.*, e.nome_evento, e.data_evento, e.img_evento, e.quant_ingressos_venda, e.valor_evento, c.nome AS nome_organizador
        FROM historico_compras hc
        INNER JOIN eventos e ON hc.nome_evento = e.nome_evento
        INNER JOIN clientes c ON e.admin_evento = c.id
        WHERE hc.id_cliente = {$infoCliente['id']}";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die('Erro na consulta SQL: ' . mysqli_error($conn));
}

$historicoCompras = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Exibição das informações
foreach ($historicoCompras as $compra) {
    echo '<div class="historico-compra">';
    echo '<img src="/img/fly/' . $compra['img_evento'] . '" alt="Imagem do Evento" style="max-height: 100px;">';
    echo '<div class="historico-compra-info">';
    echo '<p class="label">Evento: <span>' . $compra['nome_evento'] . '</span></p>';
    echo '<p class="label data">Data: <span>' . $compra['data_evento'] . '</span></p>';
    echo '<p class="label">Quantidade Ingressos: <span>' . $compra['quantidade'] . '</span></p>';
    echo '<p class="label valor">Valor Total: <span>' . $compra['valor_evento'] . '</span></p>';
    echo '<p class="label">Organizador: <span>' . $compra['nome_organizador'] . '</span></p>';
    
    // Botões
    echo '<div class="botoes">';
    echo '<p class="label status">Status: <span class="status" id="status-' . $compra['id'] . '">';
    echo getStatusText($compra['status_order']);
    echo '</span></p>';
    echo '</div><br>';

    if ($compra['status_order'] !== 'approved') {
        echo '<button class="botao" onclick="finalizarCompra(' . $compra['id'] . ')">Finalizar Compra</button>';
    } else {
        echo '<button class="botao" onclick="mostrarQRCodes(' . $compra['id'] . ')">Meus QRCodes</button>';
    }

    echo '</div>';
    echo '</div>';
}

function getStatusText($status) {
    switch ($status) {
        case 'pending':
            return 'Aguardando Pagamento';
        case 'approved':
            return 'Liberado';
        case 'rejected':
            return 'Cancelado';
        default:
            return 'Desconhecido';
    }
}
?>

<script>
    function atualizarStatus() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'atualizar_status.php', true);
        xhr.onload = function() {
            if (this.status === 200) {
                const statusUpdates = JSON.parse(this.responseText);
                statusUpdates.forEach(function(update) {
                    const statusElement = document.getElementById('status-' + update.id);
                    if (statusElement) {
                        statusElement.textContent = getStatusText(update.status_order);
                        statusElement.className = 'status ' + getStatusClass(update.status_order);
                    }
                });
            }
        };
        xhr.send();
    }

    function getStatusClass(status) {
        switch (status) {
            case 'pending':
                return 'status-aguardando';
            case 'approved':
                return 'status-liberado';
            case 'rejected':
                return 'status-cancelado';
            default:
                return '';
        }
    }

    function getStatusText(status) {
        switch (status) {
            case 'pending':
                return 'Aguardando Pagamento';
            case 'approved':
                return 'Liberado';
            case 'rejected':
                return 'Cancelado';
            default:
                return 'Desconhecido';
        }
    }

    setInterval(atualizarStatus, 5000); // Atualiza o status a cada 5 segundos

    function finalizarCompra(idCompra) {
        console.log('Finalizando compra com ID: ' + idCompra);
        // Redireciona para a página de finalização de compra com URL amigável
        window.location.href = '/finalizar_compra/' + idCompra;
    }
    
    function mostrarQRCodes(idCompra) {
        console.log('Mostrando QRCodes para compra com ID: ' + idCompra);
        // Redireciona para a página de QR Codes com URL amigável
        window.location.href = '/meus_qrcodes/' + idCompra;
    }
</script>
