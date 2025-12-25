<?php
session_start();
include('db/config.php');

if (!empty($_SESSION['cart'])) {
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
                echo 'Erro: O preço do evento não é um valor numérico.';
                exit();
            }
        } else {
            echo 'Erro ao obter o preço do evento.';
            exit();
        }
    }

    // Lembre-se de fechar a conexão com o banco de dados
    $conn->close();

    echo 'R$ ' . number_format($totalGeral, 2, ',', '');
} else {
    echo 'R$ 0,00';
}
?>
