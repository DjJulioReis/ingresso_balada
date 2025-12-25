<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Função para enviar e-mail com anexos
function sendEmailWithAttachment($to, $subject, $body, $attachments) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'mail.ingressobalada.com.br';
        $mail->SMTPAuth = true;
        $mail->Username = 'contato@ingressobalada.com.br';
        $mail->Password = 'jrjc92watr!@#';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('contato@ingressobalada.com.br', 'Ingresso Balada');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        foreach ($attachments as $attachment) {
            $mail->addAttachment($attachment);
        }

        $mail->send();
        echo 'E-mail enviado com sucesso';
    } catch (Exception $e) {
        echo 'Erro no envio do e-mail: ', $mail->ErrorInfo;
    }
}

// Recuperar parâmetros do GET
$to = $_GET['to'] ?? '';
$subject = $_GET['subject'] ?? '';
$body = $_GET['body'] ?? '';
$attachments = json_decode($_GET['attachments'] ?? '[]');

// Enviar e-mail
if (!empty($to) && !empty($subject) && !empty($body) && !empty($attachments)) {
    sendEmailWithAttachment($to, $subject, $body, $attachments);
} else {
    echo 'Parâmetros inválidos';
}
//sendmail.php
?>