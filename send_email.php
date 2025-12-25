<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $to = $_GET['to'];
    $subject = $_GET['subject']; 
    $message = $_GET['message'];
    $telefone = $_GET['telefone'];
    $attachments = json_decode($_GET['attachments']);

    $headers = "From: contato@ingressobalada.com.br"; // Substitua pelo seu e-mail
    $headers .= "\r\nMIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/related; boundary=\"boundary\"\r\n";
    
    // Construir corpo do e-mail
    $email_body = "--boundary\r\n";
    $email_body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $email_body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $email_body .= "<p>$message</p><p>Número de Telefone: $telefone</p>";

    // Enviar e-mails com anexos
    foreach ($attachments as $attachment) {
        $file = $attachment;
        $filename = basename($file);
        $file_size = filesize($file);
        $content = chunk_split(base64_encode(file_get_contents($file)));

        $email_body .= "--boundary\r\n";
        $email_body .= "Content-Type: image/png; name=\"$filename\"\r\n";
        $email_body .= "Content-Disposition: inline; filename=\"$filename\"\r\n";
        $email_body .= "Content-Transfer-Encoding: base64\r\n";
        $email_body .= "Content-ID: <$filename>\r\n";
        $email_body .= "X-Attachment-Id: " . md5(uniqid(time())) . "\r\n\r\n";
        $email_body .= $content . "\r\n\r\n";
    }

    // Adicionar texto ao corpo do e-mail
    $email_body .= '<p>Este é um e-mail automático. Por favor, não responda.</p>';
    $email_body .= "--boundary--";

    // Enviar e-mail
    mail($to, $subject, $email_body, $headers);

    echo "<script>alert('E-mails enviados com sucesso!'); window.close();</script>";
} else {
    echo "<script>alert('Acesso direto não permitido!'); window.close();</script>";
}
?>