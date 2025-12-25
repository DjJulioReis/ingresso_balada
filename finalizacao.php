<?php
require_once __DIR__ . '/includes/header.php'; // Inclui header.php que carrega config.php
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

// SDK do MercadoPago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Payment;

// Adicione as credenciais
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN);
MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);

// Obtém os parâmetros GET
$status = isset($_GET['status']) ? $_GET['status'] : 'unknown';
$amount = isset($_GET['amount']) ? $_GET['amount'] : 'N/A';
$transaction_id = isset($_GET['transaction_id']) ? $_GET['transaction_id'] : 'N/A';
$date_created = isset($_GET['date_created']) ? $_GET['date_created'] : 'N/A';

// Depuração: Imprimir parâmetros recebidos
// print_r($_GET); // Ative esta linha para depurar os parâmetros recebidos

if ($status === 'approved' && $transaction_id !== 'N/A') {
    // Obtenha os detalhes do pagamento
    $payment = Payment::find_by_id($transaction_id);

    if ($payment && $payment->status == 'approved') {
        // Obtenha o ID do pedido da compra
        $order_id = $payment->external_reference;

        // Verifique no banco de dados se o pedido existe e não teve os QR Codes gerados
        $stmt = $conn->prepare("SELECT * FROM historico_compras WHERE id = ? AND qrcodes_gerados = 'N'");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Atualize o status da compra para indicar que o pagamento foi aprovado
            $stmt_update = $conn->prepare("UPDATE historico_compras SET status_order = 'approved', qrcodes_gerados = 'S' WHERE id = ?");
            $stmt_update->bind_param("i", $order_id);
            $stmt_update->execute();

            // Redirecione para a página de geração de QR Codes
            header("Location: gerar_qrcode_online.php?order_id=$order_id");
            exit();
        } else {
            echo "Pedido não encontrado ou QR Codes já foram gerados.";
        }
    } else {
        echo "Pagamento não aprovado.";
    }
} else {
    echo "Parâmetros de pagamento inválidos.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Finalização de Compra</title>
</head>
<body>
    <div class="container">
        <header>
            <h1>Finalização de Compra</h1>
        </header>

        <main>
            <?php if ($status === 'approved'): ?>
                <p>Seu pagamento foi processado com sucesso. Abaixo estão os detalhes da sua transação:</p>
                <div class="payment-details">
                    <p><strong>Status:</strong> Pagamento confirmado.</p>
                    <p><strong>Valor:</strong> R$ <?= htmlspecialchars($amount, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>ID da Transação:</strong> <?= htmlspecialchars($transaction_id, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Data de Criação:</strong> <?= htmlspecialchars($date_created, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <p>Obrigado por escolher nossa plataforma. Em breve, você receberá mais informações por e-mail.</p>
            <?php else: ?>
                <p>Infelizmente, seu pagamento não foi concluído. Aqui estão alguns detalhes:</p>
                <div class="payment-details">
                    <p><strong>Status:</strong> Falha no pagamento.</p>
                    <p><strong>Valor Tentado:</strong> R$ <?= htmlspecialchars($amount, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>ID da Transação:</strong> <?= htmlspecialchars($transaction_id, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Data da Tentativa:</strong> <?= htmlspecialchars($date_created, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <p>Por favor, tente novamente ou entre em contato com o suporte se precisar de assistência.</p>
                <a href="retry_payment.php" class="btn btn-secondary">Tentar Novamente</a>
                <a href="contact_support.php" class="btn btn-secondary">Entrar em Contato com o Suporte</a>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
