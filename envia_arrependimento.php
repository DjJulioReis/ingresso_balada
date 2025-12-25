<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/PHPMailer/src/Exception.php';
require '/PHPMailer/src/PHPMailer.php';
require '/PHPMailer/src/SMTP.php';

// Definir as variáveis do formulário
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$numero_pedido = $_POST['numero_pedido'];
$data_compra = $_POST['data_compra'];
$evento = $_POST['evento'];
$data_evento = $_POST['data_evento'];
$local_evento = $_POST['local_evento'];
$motivo = $_POST['motivo'];
$opcao = $_POST['opcao'];
$evento_desejado = $_POST['evento_desejado'];
$data_evento_desejado = $_POST['data_evento_desejado'];

// Array para armazenar a resposta
$response = array();

// Validar o formulário
if (empty($nome) || empty($cpf) || empty($email) || empty($numero_pedido) || empty($data_compra) || empty($evento) || empty($data_evento) || empty($local_evento) || empty($motivo) || empty($opcao)) {
  $response['status'] = 'erro';
  $response['mensagem'] = 'Erro: Todos os campos do formulário são obrigatórios.';
} elseif ($opcao == "troca" && (empty($evento_desejado) || empty($data_evento_desejado))) {
  $response['status'] = 'erro';
  $response['mensagem'] = 'Erro: Para troca de ingresso, é necessário informar o evento e a data desejados.';
} else {
  // Configurar o PHPMailer
  $mail = new PHPMailer();
  $mail->isSMTP();
  $mail->Host = 'mail.ingressobalada.com.br';
  $mail->SMTPAuth = true;
  $mail->Username = 'contato@ingressobalada.com.br';
  $mail->Password = 'jrjc92watr!@#';
  $mail->SMTPSecure = 'tls';
  $mail->Port = 587;

  // Definir o remetente e o destinatário
  $mail->setFrom('contato@ingressobalada.com.br', 'Ingresso Balada');
  $mail->addAddress('endereço de e-mail da empresa');

  // Definir o assunto e o corpo do e-mail
  $mail->Subject = 'Arrependimento/Devolução/Troca de Ingresso - ' . $nome;
  $mail->Body = '

  **Dados Pessoais:**

  * Nome: ' . $nome . '
  * CPF: ' . $cpf . '
  * E-mail: ' . $email . '

  **Dados do Ingresso:**

  * Número do pedido: ' . $numero_pedido . '
  * Data da compra: ' . $data_compra . '
  * Evento: ' . $evento . '
  * Data do evento: ' . $data_evento . '
  * Local do evento: ' . $local_evento . '

  **Motivo do Arrependimento/Troca:**

  ' . $motivo . '

  **Opção:**

  * ' . ($opcao == "arrependimento" ? "Arrependimento e Devolução do Valor Pago" : "Troca de Ingresso para Outro Evento") . '

  **Evento Desejado (para Troca):**

  * Evento: ' . $evento_desejado . '
  * Data do evento: ' . $data_evento_desejado . '

  ';

  // Enviar o e-mail
  if ($mail->send()) {
    $response['status'] = 'sucesso';
    $response['mensagem'] = 'E-mail enviado com sucesso! Aguarde nosso contato.';
    echo "<script>alert ('$response')</script>";
  } else {
    $response['status'] = 'erro';
    $response['mensagem'] = 'Erro: Falha ao enviar o e-mail. Tente novamente mais tarde.';
  }
}

// Retornar a resposta como JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
