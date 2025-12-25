<?php
session_start();
include('db/config.php');

// Obtém o ID do cliente a partir da sessão (assumindo que o cliente esteja logado)
if (!isset($_SESSION['user_id'])) {
    echo 'Você precisa estar logado para visualizar o histórico de compras.';
    exit();
}

$user_id = $_SESSION['user_id'];

// Obtém as compras do cliente
$sqlCompras = "SELECT * FROM historico_compras WHERE id_cliente = $user_id";
$resultCompras = $conn->query($sqlCompras);
 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Compras</title>
</head>
<body>

<div class="container">
    <h2>Histórico de Compras</h2>

    <?php
    if ($resultCompras->num_rows > 0) {
        while ($compra = $resultCompras->fetch_assoc()) {
            echo '<div class="compra-item">';
            echo '<h3>Compra #' . $compra['id_compra'] . '</h3>';
            // Adicione mais detalhes da compra conforme necessário
            echo '</div>';
        }
    } else {
        echo 'Você ainda não fez nenhuma compra.';
    }
    ?>

</div>

</body>
</html>
