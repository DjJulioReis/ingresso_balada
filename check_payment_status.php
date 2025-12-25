<?php
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Resources\Payment;
include('db/config.php');

// Configurações do MercadoPago
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN);

// Obter dados da notificação
$json = file_get_contents('php://input');
$data = json_decode($json);

if (isset($data->id)) {
    $payment_id = $data->id;

    try {
        // Busca o pagamento pelo ID
        $payment = Payment::find_by_id($payment_id);

        if ($payment) {
            $status = $payment->status;
            $external_reference = $payment->external_reference;
            $order_id = $payment->id; // ID de pagamento

            // Atualizar o status da compra na tabela historico_compras
            $sql = "UPDATE historico_compras SET status_order = ?, order_id = ? WHERE external_reference = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $status, $order_id, $external_reference);
            $stmt->execute();
error_log("$external_reference | $status");
            echo 'Status atualizado para: ' . $status;
             // Se o status for aprovado, chama o script gerar_qrcode_online.php
            if ($status === 'approved') {
                $url = 'https://ingressobalada.com.br/gerar_qrcode_online.php?order_id=' . urlencode($external_reference);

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
            echo 'Pagamento não encontrado.';
        }
    } catch (Exception $e) {
        echo 'Erro ao processar notificação: ' . $e->getMessage();
    }
} else {
    echo 'ID do pagamento não encontrado na notificação.';
}
?>
