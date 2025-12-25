<?php
include('db/config.php'); 

// Verificar a conexão
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Configurações do QR Code
$PNG_TEMP_DIR = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'temp' . DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'temp' . DIRECTORY_SEPARATOR;
$ecc = 'H'; // Nível de correção de erros: L, M, Q, H
$pixel_Size = 10; // Tamanho do pixel
$frame_Size = 5; // Tamanho da borda
// Incluir a biblioteca QR Code
include "lib/phpqrcode/qrlib.php";

// Incluir PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Iniciar ou retomar a sessão
session_start();

// Função para adicionar texto sobre a imagem
function addTextToImage($imagePath, $textAbove, $textBelow1, $textBelow2, $fontSize1, $fontSize2) {
    $image = imagecreatefrompng($imagePath);
    $black = imagecolorallocate($image, 0, 0, 0);

    $fontPath = dirname(__FILE__) . '/lib/ARIAL.TTF'; // Caminho completo para a fonte TTF

    // Obter as dimensões da imagem do QR Code
    $qrCodeWidth = imagesx($image);
    $qrCodeHeight = imagesy($image);

    // Calcular a posição horizontal para centralizar o texto acima do QR Code
    $textWidthAbove = imagettfbbox($fontSize1, 0, $fontPath, $textAbove);
    $textWidthAbove = $textWidthAbove[2] - $textWidthAbove[0]; // Largura do texto acima
    $x1 = intval(($qrCodeWidth - $textWidthAbove) / 2);

    // Calcular a posição horizontal para centralizar o texto abaixo do QR Code
    $textWidthBelow1 = imagettfbbox($fontSize2, 0, $fontPath, $textBelow1);
    $textWidthBelow1 = $textWidthBelow1[2] - $textWidthBelow1[0]; // Largura do texto abaixo (linha 1)
    $x2 = intval(($qrCodeWidth - $textWidthBelow1) / 2);

    $textWidthBelow2 = imagettfbbox($fontSize2, 0, $fontPath, $textBelow2);
    $textWidthBelow2 = $textWidthBelow2[2] - $textWidthBelow2[0]; // Largura do texto abaixo (linha 2)
    $x3 = intval(($qrCodeWidth - $textWidthBelow2) / 2);

    // Definir as posições verticais dos textos
    $y1 = 20; // Posição vertical para o texto acima

    // Adicionar texto acima do QR Code
    imagettftext($image, $fontSize1, 0, $x1, $y1, $black, $fontPath, $textAbove);

    // Adicionar texto abaixo do QR Code (linha 1)
    imagettftext($image, $fontSize2, 0, $x2, $qrCodeHeight - $fontSize2 - 15, $black, $fontPath, $textBelow1);

    // Adicionar texto abaixo do QR Code (linha 2)
    imagettftext($image, $fontSize2, 0, $x3, $qrCodeHeight - 10, $black, $fontPath, $textBelow2);

    // Salvar a imagem atualizada
    imagepng($image, $imagePath);

    // Liberar a memória
    imagedestroy($image);
}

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

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $evento = $_POST["evento"];
    $nome_cliente = $_POST["nome_cliente"];
    $tel_cliente = $_POST["tel_cliente"];
    $email_cliente = $_POST["email_cliente"];
    $quantidade_qrcodes = $_POST["quantidade_qrcodes"];
    $tipo_venda = $_POST["tipo_venda"];
    $clienteId = '34';

    // Consulta ao banco de dados para obter o nome do evento e a data do evento
    $stmt = $conn->prepare("SELECT nome_evento, data_evento FROM eventos WHERE id = ?");
    $stmt->bind_param("i", $evento);
    $stmt->execute();
    $stmt->bind_result($nome_evento, $data_evento);
    $stmt->fetch();
    $stmt->close();

    // Gerar e salvar os QR Codes
    $_SESSION['qrcodes'] = array(); // Inicializar a variável de sessão
    $dataH = date('dmYHi'); // Correção md5 igual
    
    for ($i = 1; $i <= $quantidade_qrcodes; $i++) {
        $data = md5($nome_cliente . $i . $dataH); // Usar MD5 para gerar o nome
        $filename = $data . '.png';
        QRcode::png($data, $PNG_TEMP_DIR . $filename, $ecc, $pixel_Size, $frame_Size);

        // Salvar no banco de dados
        $status = "ativo";
        $evento = "$evento"; // Substitua pelo nome do seu evento

        $stmt = $conn->prepare("INSERT INTO qrcode (qrcode, usuario, status, evento, email_cliente, tipo_venda, clienteId) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $data, $tel_cliente, $status, $evento, $email_cliente, $tipo_venda, $clienteId);
        $stmt->execute();

        // Obter o ID gerado automaticamente
        $codigo_ingresso = $stmt->insert_id;

        $stmt->close();
// Consulta ao banco de dados para obter o nome do tipo de venda
$stmt_tipo_venda = $conn->prepare("SELECT nome_tipo FROM tipos_venda WHERE id = ?");
$stmt_tipo_venda->bind_param("i", $tipo_venda);
$stmt_tipo_venda->execute();
$stmt_tipo_venda->bind_result($nome_tipo_venda);
$stmt_tipo_venda->fetch();
$stmt_tipo_venda->close();

// Adicionar texto sobre a imagem
addTextToImage(
    $PNG_TEMP_DIR . $filename,
    $nome_evento,
    "Intransferível só será usado uma vez Data: " . $data_evento . " - Nº " . sprintf('%04d', $codigo_ingresso),
    $nome_tipo_venda . '    ' . $data,
    18,
    10,
    1,
    1,
    1,
    1
);


        // Salvar temporariamente os QR Codes na variável de sessão
        $_SESSION['qrcodes'][] = $PNG_TEMP_DIR . $filename; // Salvar o caminho completo da imagem
    }

    // Enviar e-mail com os QR Codes
    $to = $_POST['email_cliente'];
    $subject = 'Seus QR Codes';
    $body = 'Aqui estão seus QR Codes!';
    $attachments = $_SESSION['qrcodes'];

    sendEmailWithAttachment($to, $subject, $body, $attachments);
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerador de QR Codes</title>
           <style>
        .email-button {
            margin-top: 20px;
            text-align: center;
        }

        .email-button button {
            padding: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
        }

        form {
            max-width: 400px;
            margin: 0 auto;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        img {
            display: block;
            margin: 20px auto;
        }

        .whatsapp-link {
            text-align: center;
        }
        #qr {
            float: left;
            padding: 10px;
        }
        #envio {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Gerador de QR Codes</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
       
Selecione um Evento: <select id="evento" name="evento" required>
    <option value="">Selecione um evento</option>
    <?php


    // Consulta ao banco de dados para obter os eventos
    $sql = "SELECT id, nome_evento FROM eventos";
    $result = $conn->query($sql);

    // Verifica se há resultados na consulta
    if ($result->num_rows > 0) {
        // Saída dos dados de cada evento como uma opção no dropdown
        while($row = $result->fetch_assoc()) {
            echo "<option value='" . $row["id"] . "'>" . $row["nome_evento"] . "</option>";
        }
    } else {
        echo "<option value=''>Nenhum evento encontrado</option>";
    }

    // Fechando a conexão com o banco de dados

    ?>
</select><br>
echo '<pre>';
print_r($_SESSION);
echo '</pre>';

        Nome do Cliente: <input type="text" name="nome_cliente" required><br>
        E-mail do Cliente: <input type="email" name="email_cliente" required><br>
        Telefone do Cliente: <input type="number" id="tel_cliente" name="tel_cliente" required><br>
        Selecione Tipo Venda: <select id="tipo_venda" name="tipo_venda" required>
            <option value="">Selecione um tipo de venda</option>
            <?php

            // Consulta ao banco de dados para obter os tipos de venda
            $sql = "SELECT id, nome_tipo FROM tipos_venda";
            $result = $conn->query($sql);
        
            // Verifica se há resultados na consulta
            if ($result->num_rows > 0) {
                // Saída dos dados de cada tipo de venda como uma opção no dropdown
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["id"] . "'>" . $row["nome_tipo"] . "</option>";
                }
            } else {
                echo "<option value=''>Nenhum tipo de venda encontrado</option>";
            }
        
            // Fechando a conexão com o banco de dados
            $conn->close();
            ?>
        </select>
        Quantidade de QR Codes: <input type="number" name="quantidade_qrcodes" required><br>
        <input type="submit" value="Gerar QR Codes e Enviar por E-mail">
    </form>

<?php

// Exibir os QR Codes gerados para a ação atual
if (isset($_SESSION['qrcodes']) && count($_SESSION['qrcodes']) > 0) {
    echo '<div id=envio>';
    echo 'Enviamos os QR Codes para o e-mail fornecido.';
    echo '</div>';

    foreach ($_SESSION['qrcodes'] as $qrcode) {
        // Construir o caminho relativo à URL do site
        $qrcodePath = $PNG_WEB_DIR . basename($qrcode) . '?' . time();
        echo '<div id=qr>';
        echo '<img src="' . $qrcodePath . '" />';
        echo '</div>';
    }
}
?> 

</body>
</html>
