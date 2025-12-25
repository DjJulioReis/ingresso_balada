<?php
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

// SDK do MercadoPago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;

// Incluir arquivos de cabeçalho e configuração do banco de dados
include('includes/header.php');

// Adicione as credenciais
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN); // Certifique-se de que ACCESS_TOKEN está definido
MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);

// Verificar o tipo de requisição e conteúdo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
} else {
    // Encerrar o script caso não seja uma requisição válida
    http_response_code(400);
    echo "Requisição inválida.";
    exit;
}

// Verificar se os dados são válidos
if ($data && isset($data['type']) && $data['type'] === 'payment' && isset($data['data']['id'])) {
    $payment_id = $data['data']['id'];
} else {
    // Caso os dados não sejam válidos
    http_response_code(400);
    echo "Dados inválidos.";
    exit;
}

$client = new PaymentClient();

try {
    // Buscar detalhes do pagamento
    $payment = $client->get($payment_id);

    // Processar detalhes do pagamento
    $status = $payment->status;
    $statusDetail = $payment->status_detail;
    $amount = $payment->transaction_amount;
    $external_reference = $payment->external_reference;

    // Atualizar status no banco de dados
    $sql = "UPDATE historico_compras SET status_order = ?, order_id = ? WHERE external_reference = ?";
    $stmt = $conn->prepare($sql);

    // Binding dos parâmetros
    $stmt->bind_param("sss", $status, $payment_id, $external_reference);
    $stmt->execute();

    // Checar se a atualização foi bem-sucedida
    if ($stmt->affected_rows > 0) {
        echo "Compra atualizada com sucesso.";

        // Atualizar a tabela detalhes_vendas
        $sql_details = "INSERT INTO detalhes_vendas (order_id, tipo_pagamento, bandeira_cartao, parcelas, valor_taxas, data_pagamento, id_evento, id_cliente)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE tipo_pagamento = VALUES(tipo_pagamento), bandeira_cartao = VALUES(bandeira_cartao), parcelas = VALUES(parcelas), valor_taxas = VALUES(valor_taxas), data_pagamento = VALUES(data_pagamento), id_evento = VALUES(id_evento), id_cliente = VALUES(id_cliente)";
        $stmt_details = $conn->prepare($sql_details);

        // Bind dos parâmetros para detalhes_vendas
        $tipo_pagamento = $payment->payment_method_id ?? 'N/A';
        $bandeira_cartao = $payment->card->brand ?? 'N/A';
        $parcelas = $payment->installments ?? 0;
        $valor_taxas = $payment->transaction_amount - $amount;
        $data_pagamento = date('Y-m-d H:i:s');
        $id_evento = $payment->external_reference; // Ajuste conforme necessário
        $id_cliente = $payment->payer->id ?? 'N/A'; // Ajuste conforme necessário

        // Binding para detalhes_vendas
        $stmt_details->bind_param("ssssssii", $payment_id, $tipo_pagamento, $bandeira_cartao, $parcelas, $valor_taxas, $data_pagamento, $id_evento, $id_cliente);
        $stmt_details->execute();

        if ($stmt_details->affected_rows > 0) {
            echo "Detalhes da venda atualizados com sucesso.";
        } else {
            echo "Nenhum detalhe de venda encontrado para atualizar.";
        }

        // Fechar a conexão para detalhes_vendas
        $stmt_details->close();
    } else {
        echo "Nenhuma compra encontrada para atualizar.";
    }

    // Fechar a conexão para historico_compras
    $stmt->close();
    $conn->close();

    // Retornar código de sucesso para o MercadoPago
    http_response_code(200);
    echo "Notificação processada com sucesso.";

} catch (Exception $e) {
    // Log de erro para o servidor
    error_log("Erro ao consultar pagamento: " . $e->getMessage());

    // Responder com erro 500 em caso de exceção
    http_response_code(500);
    echo "Erro ao consultar pagamento.";
}
?>
