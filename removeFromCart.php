<?php
session_start();
include('db/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['event_id'])) {
        $event_id = $_POST['event_id'];

        // Validação e sanitização podem ser feitas aqui

        // Remover o item da sessão do carrinho
        unset($_SESSION['cart'][$event_id]);

        // Obter o novo total do carrinho
        $totalGeral = 0;

        foreach ($_SESSION['cart'] as $event_id => $quantity) {
            $sql = "SELECT valor_evento FROM eventos WHERE id = $event_id";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $event = $result->fetch_assoc();

                // Verifica se $event['valor_evento'] é um valor numérico antes de realizar a multiplicação
                if (is_numeric($event['valor_evento'])) {
                    $totalGeral += $event['valor_evento'] * $quantity;
                } else {
                    $error = 'Erro: O preço do evento não é um valor numérico.';
                    echo json_encode(array('error' => $error));
                    exit();
                }
            } else {
                $error = 'Erro ao obter o preço do evento.';
                echo json_encode(array('error' => $error));
                exit();
            }
        }

        // Lembre-se de fechar a conexão com o banco de dados
        $conn->close();

        // Retornar o novo total do carrinho
        $formattedGrandTotal = number_format($totalGeral, 2, '.', ''); // Formatado como número para cálculos no JavaScript
        echo json_encode(array('formattedGrandTotal' => $formattedGrandTotal));
    } else {
        $error = 'Parâmetros ausentes.';
        echo json_encode(array('error' => $error));
    }
} else {
    $error = 'Método de requisição inválido.';
    echo json_encode(array('error' => $error));
}
?>
