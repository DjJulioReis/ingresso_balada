<?php

require_once __DIR__ . '/db/config.php';

$notification = file_get_contents('php://input');

if ($notification !== false) {

    $body = json_decode($notification);

    if (json_last_error() === JSON_ERROR_NONE) {
        
        
        
    if(isset($body->data->id)){
    
            $id = $body->data->id;
           
            $curl = curl_init();
            
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://api.mercadopago.com/v1/payments/'.$id,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'GET',
              CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.ACCESS_TOKEN
              ),
            ));
            
            $response = curl_exec($curl);
            curl_close($curl);
    
            $payment = json_decode($response);
    
            if(isset($payment->id)){

                $sql    = "SELECT * FROM `historico_compras` WHERE external_reference='{$payment->external_reference}'";
                $result = mysqli_query($conn, $sql);
    
                if ($result) {
                    
                        $compras = mysqli_fetch_all($result, MYSQLI_ASSOC);
                        
                        foreach($compras as $key => $compra){
                          
                             $status = $compra['status_order'];
                             
                             if($status != "approved"){
                                $sql    = "UPDATE `historico_compras` SET status_order='{$payment->status}' WHERE external_reference='{$payment->external_reference}'";
                                $result = mysqli_query($conn, $sql);
                             }
                        }
                  }
                
            }
        }
            
        
        http_response_code(200);
        echo 'Notificação recebida com sucesso.';
        exit();
    }
}

http_response_code(400);
echo 'Erro ao processar a notificação.';
 