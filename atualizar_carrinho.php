<?php
session_start();

if (isset($_POST['cart'])) {
    $_SESSION['cart'] = json_decode($_POST['cart'], true);
    echo 'Carrinho atualizado com sucesso!';
} else {
    echo 'Erro ao atualizar o carrinho.';
}
?>
