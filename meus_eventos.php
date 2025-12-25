<style>
    .historico-compra {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        padding: 10px;
    }

    .historico-compra img {
        max-height: 200px;
        margin-right: 20px;
    }

    .historico-compra-info {
        display: flex;
        flex-direction: column;
    }

    .historico-compra p {
        margin: 5px 0;
    }

    .label {
        font-weight: bold;
        color: #333;
    }

    .data {
        color: blue;
    }

    .valor {
        color: green;
    }

    /* Adicione outras classes e cores conforme necessário */
</style>

<h3>Meus Eventos</h3>
<?php
$sql = "SELECT e.*, COALESCE(SUM(hc.valor_total), 0) AS total_vendas
        FROM eventos e
        LEFT JOIN historico_compras hc ON e.nome_evento = hc.nome_evento
        WHERE e.admin_evento = {$infoCliente['id']}
        GROUP BY e.id";

$result = mysqli_query($conn, $sql);

if ($result) {
    $eventosOrganizador = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (!empty($eventosOrganizador)) {
        foreach ($eventosOrganizador as $evento) {
            echo '<div class="historico-compra">';
            echo '<img src="/img/fly/' . $evento['img_evento'] . '" alt="Imagem do Evento" style="max-height: 100px;">';
            echo '<div class="historico-compra-info">';
            echo '<p class="label">Evento: <span>' . $evento['nome_evento'] . '</span></p>';
            echo '<p class="label data">Data: <span>' . $evento['data_evento'] . '</span></p>';
            echo '<p class="label">Quantidade Ingressos: <span>' . $evento['quant_ingressos_venda'] . '</span></p>';
            echo '<p class="label valor">Valor Total: <span>' . $evento['valor_evento'] . '</span></p>';
            echo '<p class="label">Total de Vendas: <span>' . $evento['total_vendas'] . '</span></p>';
            // Adicione mais informações conforme necessário
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo 'Nenhum evento encontrado para o organizador.';
    }
} else {
    echo 'Erro na consulta SQL: ' . mysqli_error($conn);
}

// Feche a conexão, pois não precisa mais dela
mysqli_close($conn);
?>
