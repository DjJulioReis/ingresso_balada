

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Seu Carrinho de Compras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        .cart-item {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
        }
        .cart-item img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        @media (min-width: 768px) {
            .cart-item {
                flex-direction: row;
                align-items: center;
            }
            .cart-item img {
                max-width: 150px;
                margin-right: 20px;
            }
        }
        .cart-total {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<?php include('includes/header.php');?>
<?php


if (!isset($_SESSION['user_id'])) {
  echo '<script>
          alert("Você precisa estar logado para comprar.");
          window.location.href = "/login";
        </script>';
  exit();
}

// Verifica se a sessão do carrinho já foi inicializada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array(); // Inicializa o carrinho como um array vazio se ainda não estiver definido na sessão
}
?>
<div class="container">
    <h2 class="mb-4">Seu Carrinho de Compras</h2>

    <div class="row">
        <div class="col-12">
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
                    echo '<p>Quantidade: <input type="number" min="1" value="' . $quantity . '" class="quantity-input" data-event-id="' . $event_id . '" oninput="correctInput(this)"></p>';
                    
                    $precoEvento = floatval(str_replace(',', '.', $event['valor_evento']));
                    
                    if (is_numeric($precoEvento)) {
                        echo '<p>Preço Unitário: R$ ' . number_format($precoEvento, 2, ',', '') . '</p>';
                        echo '<p>Taxa unitária por ingresso: R$ <span class="taxa" data-event-id="' . $event_id . '"></span></p>'; // Exibição da taxa
                        echo '<p>Total ingressos sem taxas:  <span class="total-price" data-event-id="' . $event_id . '" data-preco="' . $precoEvento . '">' . number_format($precoEvento * $quantity, 2, ',', '') . '</span></p>';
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
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <!-- Total Geral -->
            <div class="cart-total">
                <h4 class="mb-3">Total do Carrinho</h4>
                <p>Total do Evento: R$ <span class="cart-grand-total"></span></p>
                <p>Total das Taxas: R$ <span class="taxas-total"></span></p>
                <p>Total Geral: R$ <span class="total-geral"></span></p>
                <form id="finalizarCompraForm" method="POST" action="finalizarCompra.php">
                    <input type="hidden" id="totalEventos" name="totalEventos" value="">
                    <input type="hidden" id="totalTaxas" name="totalTaxas" value="">
                    <button type="submit" class="btn btn-success btn-block">Finalizar Compra</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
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

        // Função para calcular a taxa
        function calcularTaxa(preco) {
            if (preco <= 50) {
                return 5; // Taxa fixa de R$ 5,00 para eventos até R$ 50,00
            } else {
                return preco * 0.1; // 10% do valor do evento como taxa
            }
        }

        // Função para atualizar o carrinho
        function updateCart() {
            let totalEventos = 0;
            let totalTaxas = 0;
            $('.cart-item').each(function() {
                const eventId = $(this).data('event-id');
                const quantity = parseInt($('.quantity-input[data-event-id="' + eventId + '"]').val(), 10);
                const precoEvento = parseFloat($('.total-price[data-event-id="' + eventId + '"]').data('preco')) || 0;
                const taxa = calcularTaxa(precoEvento);
                const newTotal = precoEvento * quantity;
                
                if (!isNaN(quantity) && !isNaN(precoEvento)) {
                    $('.taxa[data-event-id="' + eventId + '"]').text(taxa.toFixed(2).replace('.', ','));
                    $('.total-price[data-event-id="' + eventId + '"]').text('R$ ' + (newTotal).toFixed(2).replace('.', ','));
                    totalEventos += newTotal;
                    totalTaxas += taxa * quantity;
                }
            });
            $('.cart-grand-total').text(totalEventos.toFixed(2).replace('.', ','));
            $('.taxas-total').text(totalTaxas.toFixed(2).replace('.', ','));
            $('.total-geral').text((totalEventos + totalTaxas).toFixed(2).replace('.', ','));
            
            // Atualiza os valores nos campos ocultos
            $('#totalEventos').val(totalEventos.toFixed(2));
            $('#totalTaxas').val(totalTaxas.toFixed(2));
            
            // Atualiza a sessão PHP com os valores do carrinho
            $.ajax({
                type: 'POST',
                url: 'atualizar_carrinho.php',
                data: {cart: JSON.stringify(getUpdatedCart())},
                success: function(response) {
                    console.log(response); // Apenas para fins de depuração - você pode remover esta linha se preferir
                }
            });
        }

        // Função para remover do carrinho
        function removeFromCart(eventId) {
            $('.cart-item[data-event-id="' + eventId + '"]').remove();
            updateCart();
        }

        // Função para obter o carrinho atualizado
        function getUpdatedCart() {
            let updatedCart = {};
            $('.cart-item').each(function() {
                const eventId = $(this).data('event-id');
                const quantity = parseInt($('.quantity-input[data-event-id="' + eventId + '"]').val(), 10);
                if (!isNaN(quantity) && quantity > 0) {
                    updatedCart[eventId] = quantity;
                }
            });
            return updatedCart;
        }
    });
</script>

</body>
</html>
