<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['event_id']) && isset($_POST['quantity'])) {
        $event_id = $_POST['event_id'];
        $quantity = $_POST['quantity'];

        // Adicione o evento à sessão do carrinho
        $_SESSION['cart'][$event_id] = $quantity;

        echo 'Evento adicionado ao carrinho com sucesso!';
        exit();
    }
}

echo 'Erro ao processar a solicitação.';
