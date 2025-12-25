<?php
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

// SDK do MercadoPago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;

// Incluir arquivos de cabeçalho e configuração do banco de dados
include('includes/header.php');

// Adicione as credenciais
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN);
MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);

$payment_id = $_GET['payment_id'] ?? null;
$preference_id = $_GET['pref_id'] ?? null;

if (!$payment_id && !$preference_id) {
    echo "Parâmetro payment_id ou pref_id não encontrado.";
    exit();
}

$client = new PaymentClient();

try {
    if ($payment_id) {
        $payment = $client->get($payment_id);
    } else {
        $clientPreference = new PreferenceClient();
        $preference = $clientPreference->get($preference_id);
        $payment = $client->get($preference->payments[0]->id);
    }

    $status = $payment->status;
    $statusDetail = $payment->status_detail;
    $amount = $payment->transaction_amount;
    $order_id = $payment->external_reference;

    // Atualizar o status da compra na tabela historico_compras
    $sql = "UPDATE historico_compras SET status_order = ?, order_id = ? WHERE external_reference = ?";
    $stmt = $conn->prepare($sql);

    // Variáveis para bind_param
    $status_order = $status;
    $order_id_var = $order_id;
    $external_reference_var = $order_id;

    // Binding
    $stmt->bind_param("sss", $status_order, $order_id_var, $external_reference_var);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo "Compra atualizada com sucesso.";
        
        // Atualizar ou inserir detalhes da venda na tabela detalhes_vendas
        $sql_details = "INSERT INTO detalhes_vendas (order_id, tipo_pagamento, bandeira_cartao, parcelas, valor_taxas, data_pagamento, id_evento, id_cliente)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE tipo_pagamento = VALUES(tipo_pagamento), bandeira_cartao = VALUES(bandeira_cartao), parcelas = VALUES(parcelas), valor_taxas = VALUES(valor_taxas), data_pagamento = VALUES(data_pagamento), id_evento = VALUES(id_evento), id_cliente = VALUES(id_cliente)";
        $stmt_details = $conn->prepare($sql_details);

        // Variáveis para bind_param para detalhes_vendas
        $tipo_pagamento = $payment->payment_method_id ?? 'N/A'; // Defina valores padrão ou extraia do objeto $payment conforme necessário
        $bandeira_cartao = $payment->card->brand ?? 'N/A';
        $parcelas = $payment->installments ?? 0;
        $valor_taxas = $payment->transaction_amount - $amount;
        $data_pagamento = date('Y-m-d H:i:s');
        $id_evento = $payment->external_reference; // Ajuste conforme necessário
        $id_cliente = $payment->payer->id ?? 'N/A'; // Ajuste conforme necessário

        // Binding para detalhes_vendas
        $stmt_details->bind_param("ssssssii", $order_id, $tipo_pagamento, $bandeira_cartao, $parcelas, $valor_taxas, $data_pagamento, $id_evento, $id_cliente);
        $stmt_details->execute();

        if ($stmt_details->affected_rows > 0) {
            echo "Detalhes da venda atualizados com sucesso.";
        } else {
            echo "Nenhum detalhe de venda encontrado para atualizar.";
        }

        // Remover o item da sessão do carrinho
        unset($_SESSION['cart']);

        // Se o status for aprovado, chama o script gerar_qrcode_online.php
        if ($status === 'approved') {
            $url = 'https://ingressobalada.com.br/gerar_qrcode_online.php?order_id=' . urlencode($order_id);

            // Inicializa cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode == 200) {
                echo $response;
            } else {
                echo "Erro ao gerar QR Codes. Código HTTP: $httpCode";
            }
        }
    } else {
        echo "Nenhuma compra encontrada para atualizar.";
    }

    $conn->close();
} catch (Exception $e) {
    error_log("Erro ao consultar pagamento: " . $e->getMessage());
    echo "Erro ao consultar pagamento.";
}
?>
