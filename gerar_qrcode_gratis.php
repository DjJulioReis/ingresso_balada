<?php
include('db/config.php');
require_once __DIR__ . '/lib/phpqrcode/qrlib.php';

// Verifica a conexão
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Falha na conexão com o banco de dados: " . $conn->connect_error]));
}

// Configurações do QR Code
$PNG_TEMP_DIR = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'temp' . DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'temp' . DIRECTORY_SEPARATOR;
$ecc = 'H'; // Nível de correção de erros: L, M, Q, H
$pixel_Size = 10; // Tamanho do pixel
$frame_Size = 5; // Tamanho da borda

// Função para adicionar o QR Code à imagem de fundo e inserir texto
function addQrCodeToBackground($backgroundPath, $qrCodePath, $outputPath, $eventData) {
    $backgroundExt = strtolower(pathinfo($backgroundPath, PATHINFO_EXTENSION));

    // Carregar a imagem de fundo e o QR Code
    switch ($backgroundExt) {
        case 'jpg':
        case 'jpeg':
            $background = imagecreatefromjpeg($backgroundPath);
            break;
        case 'png':
            $background = imagecreatefrompng($backgroundPath);
            break;
        default:
            die(json_encode(["status" => "error", "message" => "Formato de imagem não suportado: $backgroundExt"]));
    }
    $qrCode = imagecreatefrompng($qrCodePath);

    // Obter dimensões da imagem de fundo e do QR Code
    $backgroundWidth = imagesx($background);
    $backgroundHeight = imagesy($background);
    $qrCodeWidth = imagesx($qrCode);
    $qrCodeHeight = imagesy($qrCode);

    // Calcular nova largura e altura do QR Code (40% da largura da imagem de fundo)
    $newQrCodeWidth = intval($backgroundWidth * 0.4);
    $newQrCodeHeight = intval($newQrCodeWidth * $qrCodeHeight / $qrCodeWidth);

    // Redimensionar o QR Code
    $resizedQrCode = imagecreatetruecolor($newQrCodeWidth, $newQrCodeHeight);
    imagecopyresampled($resizedQrCode, $qrCode, 0, 0, 0, 0, $newQrCodeWidth, $newQrCodeHeight, $qrCodeWidth, $qrCodeHeight);

    // Posicionar o QR Code à esquerda da imagem de fundo
    $qrCodeX = 20; // Margem esquerda
    $qrCodeY = intval(($backgroundHeight - $newQrCodeHeight) / 2); // Centralizado verticalmente

    // Mesclar o QR Code redimensionado com a imagem de fundo
    imagecopy($background, $resizedQrCode, $qrCodeX, $qrCodeY, 0, 0, $newQrCodeWidth, $newQrCodeHeight);

    // Adicionar dados do evento à direita da imagem de fundo
    $white = imagecolorallocate($background, 255, 255, 255);
    $black = imagecolorallocate($background, 0, 0, 0);
    $fontPath = dirname(__FILE__) . '/lib/ARIAL.TTF'; // Caminho para a fonte TTF
    $fontSize = 25;
    $thickness = 5; // Espessura da borda preta

    // Definir as posições e textos
    $textX = $qrCodeX + $newQrCodeWidth + 20; // Margem direita do QR Code
    $textY = 330; // Posição inicial do texto
    $lineSpacing = 50; // Espaçamento entre linhas

    // Adicionar cada linha de texto com borda
    foreach ($eventData as $text) {
        // Desenhar a borda preta
        for ($x = -$thickness; $x <= $thickness; $x++) {
            for ($y = -$thickness; $y <= $thickness; $y++) {
                if ($x != 0 || $y != 0) {
                    imagettftext($background, $fontSize, 0, $textX + $x, $textY + $y, $black, $fontPath, $text);
                }
            }
        }
        // Desenhar o texto branco
        imagettftext($background, $fontSize, 0, $textX, $textY, $white, $fontPath, $text);
        $textY += $lineSpacing;
    }

    // Salvar a imagem final
    imagepng($background, $outputPath);

    // Liberar a memória
    imagedestroy($background);
    imagedestroy($qrCode);
    imagedestroy($resizedQrCode);
}

// Recebe o clienteId via POST
$clienteId = $_POST['clienteId'] ?? null;

if ($clienteId) {
    // Consultar a tabela qrcode para obter informações necessárias
    $stmt = $conn->prepare("SELECT evento, evento FROM qrcode WHERE clienteId = ?");
    $stmt->bind_param("i", $clienteId);
    $stmt->execute();
    $stmt->bind_result($nome_evento, $id_event);
    $stmt->fetch();
    $stmt->close();

    if ($nome_evento) {
        // Consultar a tabela clientes para obter informações do cliente e verificar nível de acesso
        $stmt = $conn->prepare("SELECT nome, email, telefone, nivel_acesso FROM clientes WHERE id = ?");
        $stmt->bind_param("i", $clienteId);
        $stmt->execute();
        $stmt->bind_result($nome_cliente, $email_cliente, $telefone_cliente, $nivel_acesso);
        $stmt->fetch();
        $stmt->close();

        // Verificar se o nível de acesso é 2 ou maior
        if ($nivel_acesso >= 2) {
            // Consultar a tabela eventos para obter a imagem do evento
            $stmt = $conn->prepare("SELECT img_facebook_evento, nome_evento FROM eventos WHERE id = ?");
            $stmt->bind_param("i", $id_event);
            $stmt->execute();
            $stmt->bind_result($img_facebook_evento, $nome_event);
            $stmt->fetch();
            $stmt->close();

            if ($img_facebook_evento) {
                // Caminho da imagem de fundo
                $backgroundPath = 'img/facebook/' . $img_facebook_evento;

                // Gerar e salvar os QR Codes
                $dataH = date('dmYHi');
                $_SESSION['qrcodes'] = array();

                // Suponha que o número de QR Codes seja definido conforme sua lógica ou passado por parâmetro
                $quantidade_qrcodes = 1; // Ajuste conforme sua necessidade
                $data_evento = date('Y-m-d'); // Supondo que a data do evento seja a data atual
                $data_formatada = DateTime::createFromFormat('Y-m-d', $data_evento)->format('d/m/Y');
                $nome_evento_maiusculo = strtoupper($nome_evento);

                for ($i = 1; $i <= $quantidade_qrcodes; $i++) {
                    $data = md5($nome_cliente . $i . $dataH);
                    $filename = $data . '.png';
                    $qrCodePath = $PNG_TEMP_DIR . $filename;
                    QRcode::png($data, $qrCodePath, $ecc, $pixel_Size, $frame_Size);

                    // Dados do evento para adicionar à imagem de fundo
                    $eventData = [
                        "$nome_evento_maiusculo",
                        "Data: $data_formatada",
                        "Nº $data"
                    ];

                    // Caminho da imagem final
                    $outputPath = $PNG_TEMP_DIR . 'final_' . $filename;

                    // Adicionar QR Code à imagem de fundo e adicionar texto
                    addQrCodeToBackground($backgroundPath, $qrCodePath, $outputPath, $eventData);

                    // Adicionar QR Code à lista
                    $_SESSION['qrcodes'][] = $outputPath;
                    // Gerar um novo order_id
                    $agora = date('d/m/Y H:i:s');
                    $orderId = md5("$agora $clienteId");
                    // Salvar no banco de dados
                    $status = "ativo";
                    $tipo_venda = "gratis";
                    $tel_cliente = preg_replace("/[^0-9]/", "", $telefone_cliente);
                    $stmt = $conn->prepare("INSERT INTO qrcode (qrcode, usuario, status, evento, email_cliente, tipo_venda, clienteId, order_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssss", $data, $tel_cliente, $status, $nome_evento_maiusculo, $email_cliente, $tipo_venda, $clienteId, $orderId);
                    $stmt->execute();
                    
                    // Inserir na tabela historico_compras
                    $quantidade = 1; // Ajuste conforme necessário
                    $valor_unit = 1; // Valor unitário gratuito
                    $valor_total = 1; // Valor total gratuito
                    $parcelas = 1; // Quantidade Parcelas
                    $status_order = "approved";
                    $external_reference = $orderId;
                    $tipo_pagamento = "gratis";
                    // Inserir na tabela historico_compras
                    $stmt = $conn->prepare("INSERT INTO historico_compras (id_cliente, nome_evento, id_event, status_order, external_reference, quantidade, valor_unit, valor_total, data_evento, id_organizador, status, order_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("isssssssssss", $clienteId, $nome_event, $id_event, $status_order, $orderId, $quantidade, $valor_unit, $valor_total, $data_evento, $clienteId, $status_order, $orderId);
                    $stmt->execute();

                    // Inserir na tabela detalhes_vendas
                    $valor_taxas = 0; // Ajuste conforme necessário
                    $stmt = $conn->prepare("INSERT INTO detalhes_vendas (order_id, tipo_pagamento, bandeira_cartao, parcelas, valor_taxas, data_pagamento, id_evento, id_cliente) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssss", $orderId, $tipo_pagamento, $bandeira_cartao, $parcelas, $valor_taxas, $agora, $id_event, $clienteId);
                    $stmt->execute();
                    $stmt->close();
                }

                // Retornar resposta JSON
                $baseUrl = "https://ingressobalada.com.br/temp/";
                $qrcodes = array_map(function ($path) use ($baseUrl) {
                    return $baseUrl . basename($path);
                }, $_SESSION['qrcodes']);
                
                echo json_encode(["status" => "success", "qrcodes" => $qrcodes]);
            } else {
                echo json_encode(["status" => "error", "message" => "Imagem do evento não encontrada."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Acesso não autorizado."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Evento não encontrado."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID do cliente não fornecido."]);
}

$conn->close();
?>