<?php
session_start();
include('includes/header.php');
include('db/config.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Seu Carrinho de Compras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <style>
        .cart-section .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .cart-section .cart-item img {
            height: 150px;
            margin-right: 20px;
        }

        .cart-section .cart-item-details {
            flex-grow: 1;
        }

        .cart-section .cart-total {
            margin-top: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .cart-section .cart-grand-total {
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Seu Carrinho de Compras</h2>

    <div class="row cart-section">
        <div class="col-md-8">
            <?php
            foreach ($_SESSION['cart'] as $event_id => $quantity) {
                // Consulta o banco de dados para obter os detalhes do evento
                $sql = "SELECT * FROM eventos WHERE id = $event_id";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $event = $result->fetch_assoc();

                    echo '<div class="cart-item" data-event-id="' . $event_id . '">';
                    echo '<img src="/img/fly/' . $event['img_evento'] . '" alt="' . $event['nome_evento'] . '">';
                    echo '<div class="cart-item-details">';
                    echo '<h5>' . $event['nome_evento'] . '</h5>';
                    echo '<p>Quantidade: <input type="number" min="1" value="' . $quantity . '" class="quantity-input" data-event-id="' . $event_id . '"></p>';
                    
                    $precoEvento = floatval(str_replace(',', '.', $event['valor_evento']));
                    
                    if (is_numeric($precoEvento)) {
                        echo '<p>Preço Unitário: R$ ' . number_format($precoEvento, 2, ',', '') . '</p>';
                        echo '<p>Total: R$ <span class="total-price" data-event-id="' . $event_id . '" data-preco="' . $precoEvento . '">' . number_format($precoEvento * $quantity, 2, ',', '') . '</span></p>';
                    } else {
                        echo '<p class="text-danger">Erro: O preço do evento não é um valor numérico.</p>';
                    }
                    
                    echo '<button class="btn btn-danger remove-from-cart" data-event-id="' . $event_id . '">Remover do Carrinho</button>';
                    echo '</div>'; // Fim da div cart-item-details
                    echo '</div>'; // Fim da div cart-item
                }
            }
            ?>
        </div>

        <div class="col-md-4">
            <!-- Total Geral -->
            <div class="cart-total">
                <h4 class="mb-3">Total do Carrinho</h4>
                <p>Total Geral: R$ <span class="cart-grand-total"></span></p>
                <a href="finalizarCompra" class="btn btn-success btn-finalizar-compra">Finalizar Compra</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Adicione a lógica do carrinho aqui
    $(document).ready(function() {
        $('.quantity-input').on('change', function() {
            updateCart();
        });

        $('.remove-from-cart').on('click', function() {
            const eventId = $(this).data('event-id');
            removeFromCart(eventId);
        });

        // Chama a função updateCart() ao carregar a página
        updateCart();

        // Função para atualizar o carrinho
        function updateCart() {
            let totalGeral = 0;
            $('.cart-item').each(function() {
                const eventId = $(this).data('event-id');
                const quantity = parseInt($('.quantity-input[data-event-id="' + eventId + '"]').val(), 10);
                const precoEvento = parseFloat($('.total-price[data-event-id="' + eventId + '"]').data('preco')) || 0;
        
                if (!isNaN(quantity) && !isNaN(precoEvento)) {
                    const newTotal = precoEvento * quantity;
                    $('.total-price[data-event-id="' + eventId + '"]').text('R$ ' + newTotal.toFixed(2).replace('.', ','));
                    totalGeral += newTotal;
                }
            });
            $('.cart-grand-total').text(totalGeral.toFixed(2).replace('.', ','));
        }

        // Função para remover do carrinho
        function removeFromCart(eventId) {
            $('.cart-item[data-event-id="' + eventId + '"]').remove();
            updateCart();
        }
    });
</script>

</body>
</html>
