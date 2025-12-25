<?php
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

// SDK do MercadoPago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;

// Incluir arquivos de cabeçalho e configuração do banco de dados
include('includes/header.php');

// Adicione as credenciais
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN);
MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
$taxa_fixa = TAXA_FIXED;

function guidv4($data = null) {
    $data = $data ?? random_bytes(16);
    assert(strlen($data) == 16);

    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

$external_reference = guidv4();

if (empty($_SESSION['cart'])) {
    echo '<center><h1>Seu carrinho está vazio.</h1></center>';
    exit();
}

if (!isset($_SESSION['user_id'])) {
    echo 'Você precisa estar logado para finalizar a compra.';
    exit();
}

$user_id = $_SESSION['user_id'];

// Obter informações do cliente
$sqlCliente = "SELECT nome, email FROM clientes WHERE id = $user_id";
$resultCliente = $conn->query($sqlCliente);

if ($resultCliente->num_rows > 0) {
    $cliente = $resultCliente->fetch_assoc();
} else {
    echo 'Cliente não encontrado.';
    exit();
}

$detalhesCompra = array();
$total_taxas = 0;
$all_value = 0;
$description_payment = "";

foreach ($_SESSION['cart'] as $event_id => $quantity) {
    $sqlEvento = "SELECT * FROM eventos WHERE id = $event_id";
    $resultEvento = $conn->query($sqlEvento);

    if ($resultEvento->num_rows > 0) {
        $evento = $resultEvento->fetch_assoc();
        $valor_unitario = (float)str_replace(',', '.', str_replace('.', '', $evento['valor_evento']));
        $valor_total = $valor_unitario * (int)$quantity;
        
        $taxas = $quantity * TAXA_FIXED;
        $total_taxas += $taxas;
        $all_value += (float)$valor_total + $taxas;
        
        $description_payment .= " - " . $evento['nome_evento'];

        $id_organizador = $evento['admin_evento'];

        if ($id_organizador == $user_id) {
            echo "Não é possível pagar para você mesmo.";
            exit();
        }

        $detalhesCompra[] = array(
            'id_evento' => $evento['id'],
            'id_organizador' => $id_organizador,
            'id_cliente' => $user_id,
            'nome_evento' => $evento['nome_evento'],
            'quantidade' => $quantity,
            'valor_total' => (float)$valor_total + TAXA_FIXED,
            'valor_unitario' => $valor_unitario,
            'taxas' => $taxas,
            'data_evento' => $evento['data_evento'],
            'status' => 'Aguardando Pagamento',
        );
    }
}

$description_payment = rtrim($description_payment, " - ");

$items = [];

foreach ($detalhesCompra as $detalhe) {
    $valor_total_insert = $detalhe['valor_unitario'] * (int)$detalhe['quantidade'];
    $valor_total_com_taxas = $valor_total_insert + $detalhe['taxas'];

    $sql = "INSERT INTO `historico_compras` (id_cliente, nome_evento, id_event, external_reference, quantidade, valor_unit, valor_total, data_evento, id_organizador, status) VALUES 
            ('{$user_id}', '{$detalhe['nome_evento']}', '{$detalhe['id_evento']}', '{$external_reference}', '{$detalhe['quantidade']}', '{$detalhe['valor_unitario']}', '{$valor_total_com_taxas}', '{$detalhe['data_evento']}', '{$detalhe['id_organizador']}', '0')";
    $result = mysqli_query($conn, $sql);

    $items[] = [
        "id" => $detalhe['id_evento'],
        "title" => $detalhe['nome_evento'],
        "description" => $detalhe['nome_evento'],
        "currency_id" => "BRL",
        "quantity" => (int)$detalhe['quantidade'],
        "unit_price" => $detalhe['valor_unitario']
    ];
}

$items[] = [
    "id" => uniqid(),
    "title" => 'Taxa',
    "description" => 'Taxa de serviço',
    "currency_id" => "BRL",
    "quantity" => 1,
    "unit_price" => $total_taxas
];

$payer = [
    "name" => $cliente['nome'],
    "surname" => '',
    "email" => $cliente['email'],
];

$request = [
    "items" => $items,
    "payer" => $payer,
    "payment_methods" => [
        "default_payment_method_id" => "master", // Certifique-se de que esse ID está correto
        "excluded_payment_types" => [
            ["id" => "visa"] // Certifique-se de que o ID "visa" está correto
        ],
        "installments" => 3, // Número máximo de parcelas permitido
        "default_installments" => 1 // Número padrão de parcelas
    ],
    "external_reference" => $external_reference, // Referência externa associada à transação
    "notification_url" => 'https://ingressobalada.com.br/inp_notification.php', // URL de notificação para atualizações de pagamento
    "back_urls" => [
        "success" => "https://ingressobalada.com.br/inp_notification.php", // URL para onde o usuário é redirecionado após pagamento aprovado
        "failure" => "https://ingressobalada.com.br/return_page.php", // URL para onde o usuário é redirecionado após falha no pagamento
        "pending" => "https://ingressobalada.com.br/return_page.php" // URL para onde o usuário é redirecionado se o pagamento ficar pendente
    ],
    "auto_return" => "approved", // Redirecionamento automático após aprovação do pagamento
    "binary_mode" => true // O pagamento é aceito ou rejeitado sem ficar pendente
];


$client = new PreferenceClient();
try {
    $preference = $client->create($request);
    $preference_id = $preference->id;

    $_SESSION['preference_id'] = $preference_id;
    $_SESSION['all_value'] = $all_value;
    $_SESSION['external_reference'] = $external_reference;
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra</title>
    <script src="https://sdk.mercadopago.com/js/v2"></script> <!-- Carregar o SDK -->
</head>
<body>

<h1>Finalizar Compra</h1>

<!-- Div onde o Checkout Pro será exibido -->
<div id="mercadoPagoCheckout"></div>

<script>
    // Inicializar o Mercado Pago com sua public_key
    const mp = new MercadoPago('APP_USR-c620e152-2637-4df8-b9b5-df1d010b1a49', {
        locale: 'pt-BR'
    });

    // Configurar a preferência e carregar o Checkout Pro na div
    mp.checkout({
        preference: {
            id: '<?php echo $_SESSION['preference_id']; ?>' // ID da preferência de pagamento gerada
        },
        render: {
            container: '#mercadoPagoCheckout', // Onde o iframe será exibido
            label: 'Pagar', // Texto do botão
        }
    });
</script>

</body>
</html>