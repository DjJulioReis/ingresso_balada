<?php

@session_start();

require_once __DIR__ . '/db/config.php';

// SDK do Mercado Pago
require_once __DIR__ . '/lib/mercadopago/vendor/autoload.php';

// SDK do MercadoPago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Exceptions\MPApiException;

// Adicione as credenciais
MercadoPagoConfig::setAccessToken(ACCESS_TOKEN);
MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);

$body = json_decode(file_get_contents("php://input"));

unset($_SESSION['cart']);

$value = $_SESSION['all_value'];
$external_reference = $_SESSION['external_reference'];
$description_payment = $_SESSION['description_payment'];

// se nao for requisição do formulario do cartao
if (!isset($body->token)) {
    
    $preference_id = $_REQUEST['preference_id'];
     
    $preferenceClient = new PreferenceClient();
    $preference = $preferenceClient->get($preference_id);
    
    $client = new PaymentClient();

    $createRequest = [
          "transaction_amount" => (float)$value,
          "description" => $description_payment,
          "external_reference" => $external_reference,
          "notification_url" => 'https://ingressobalada.com.br/notificacoes_mercadopago.php',
          "payment_method_id" => "pix",
          "payer" => [
            "email" => $body->payer->email
          ]
    ];

    try{
        $payment = $client->create($createRequest);
        echo json_encode($payment);
    } catch (MPApiException $e) {
        echo "Status code: " . $e->getApiResponse()->getStatusCode() . "\n";
        echo "Content: ";
        var_dump($e->getApiResponse()->getContent());
        echo "\n";
    } catch (\Exception $e) {
        echo $e->getMessage();
    }

 }else if(isset($body->token)){
    
        $client = new PaymentClient();
    
        $createRequest = [
            "transaction_amount" => $body->transaction_amount,
            "description" => $description_payment,
            "external_reference" => $external_reference,
            "notification_url"   => URL_NOTIFICATION,
            "issuer_id" => $body->issuer_id,
            "token" => $body->token,
            "installments"  => $body->installments,
            "payment_method_id" => $body->payment_method_id,
            "payer" => [
                "email" => $body->payer->email,
                "identification" => [
                    "type" => $body->payer->identification->type,
                    "number" => $body->payer->identification->number
                ]
            ]
        ];
    
    
    
        try{
            
            $payment = $client->create($createRequest);
            echo json_encode($payment);
            
        } catch (MPApiException $e) {
            echo json_encode(['status' => $e->getApiResponse()->getStatusCode(), 'error' => $e->getApiResponse()->getContent()]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 500, 'error' =>$e->getMessage()]);
        }
    
}













