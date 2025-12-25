<?php
include('db/config.php');
require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// Processar o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar a conexão
    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    // Coletar dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $rg = $_POST['rg'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cep = $_POST['cep'];
    $sexo = $_POST['sexo'];
    $receber_ofertas = $_POST['receber_ofertas'];

    // Gerar token
    $token = md5(uniqid($email, true));
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    // Inserir dados do cliente no banco de dados
    $sql = "INSERT INTO clientes (nome, email, senha, telefone, rg, cpf, endereco, cidade, estado, cep, sexo, receber_ofertas, token, validado) 
            VALUES ('$nome', '$email', '$senhaHash','$telefone', '$rg', '$cpf', '$endereco', '$cidade', '$estado', '$cep', '$sexo', '$receber_ofertas', '$token', 0)";

    if ($conn->query($sql) === TRUE) {
        // Configuração do PHPMailer
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            // Configurações do servidor SMTP
            $mail->isSMTP();
            $mail->Host = 'mail.encontrodedjs.com.br';
            $mail->SMTPAuth = true;
            $mail->Username = 'contato@encontrodedjs.com.br';
            $mail->Password = 'jrjc92watr';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('contato@encontrodedjs.com.br', 'Ingresso Balada');
            $mail->addAddress($email, $nome);

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Validação de Conta';
            $mail->Body    = 'Clique no link para validar sua conta: <a href="https://encontrodedjs.com.br/validar.php?token=' . $token . '">Validar Conta</a>';

            // Tente enviar o e-mail
            $mail->send();

            // Resposta para o AJAX
            echo json_encode(array('success' => true, 'message' => 'E-mail de validação enviado.'));
        } catch (Exception $e) {
            // Em caso de erro no envio de e-mail
            $error_message = "Erro ao enviar e-mail: {$mail->ErrorInfo}";
            echo json_encode(array('success' => false, 'message' => $error_message));
        }
    } else {
        // Em caso de erro na consulta ao banco de dados
        $error_message = "Erro ao cadastrar cliente: " . $conn->error;
        echo json_encode(array('success' => false, 'message' => $error_message));
    }

    $conn->close();
}
?>
