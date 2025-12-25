<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Redirecionar para a página de login se não estiver logado
    header("Location: login.php");
    exit;
}

// Incluir arquivo de configuração do banco de dados
include('db/config.php');

// Consultar o banco de dados para obter os dados do cliente
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM clientes WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$cliente = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Seu Site de Ingressos</title>
    <!-- Adicionando Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php 
        include('includes/header.php');
    ?>
    <div class="container mt-5">
        <div id="mensagem"></div>
        <form id="formularioArrependimento" action="envia_arrependimento.php" method="post">
            <h1 class="mb-4">Formulário de Arrependimento, Devolução e Troca de Ingresso</h1>
            <p>Informamos que, de acordo com o Código de Defesa do Consumidor, você tem o direito de se arrepender da compra de seu ingresso e solicitar a devolução do valor pago, sem qualquer ônus, no prazo de 7 dias a contar da data da compra.</p>
            <p>Para exercer esse direito, preencha este formulário e envie-o para o e-mail [endereço de e-mail da empresa].</p>
            <hr>

            <div class="form-group">
                <label for="nome">Nome completo:</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $cliente['nome']; ?>" required>
            </div>
            <div class="form-group">
                <label for="cpf">Número do CPF:</label>
                <input type="text" class="form-control" id="cpf" name="cpf" value="<?php echo $cliente['cpf']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Endereço de e-mail:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $cliente['email']; ?>" required>
            </div>
            <hr>

            <h2>Dados do Ingresso</h2>
            <div class="form-group">
                <label for="numero_pedido">Número do pedido:</label>
                <input type="text" class="form-control" id="numero_pedido" name="numero_pedido" required>
            </div>
            <div class="form-group">
                <label for="data_compra">Data da compra:</label>
                <input type="date" class="form-control" id="data_compra" name="data_compra" required>
            </div>
            <div class="form-group">
                <label for="evento">Evento:</label>
                <input type="text" class="form-control" id="evento" name="evento" required>
            </div>
            <div class="form-group">
                <label for="data_evento">Data do evento:</label>
                <input type="date" class="form-control" id="data_evento" name="data_evento" required>
            </div>
            <div class="form-group">
                <label for="local_evento">Local do evento:</label>
                <input type="text" class="form-control" id="local_evento" name="local_evento" required>
            </div>
            <hr>

            <h2>Motivo do Arrependimento/Troca</h2>
            <div class="form-group">
                <textarea class="form-control" id="motivo" name="motivo" rows="4" cols="50" required></textarea>
            </div>
            <hr>

            <h2>Opção</h2>
            <div class="form-check">
                <input type="radio" class="form-check-input" id="arrependimento" name="opcao" value="arrependimento" checked>
                <label class="form-check-label" for="arrependimento">Arrependimento e Devolução do Valor Pago</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input" id="troca" name="opcao" value="troca">
                <label class="form-check-label" for="troca">Troca de Ingresso para Outro Evento</label>
            </div>
            <hr>

            <h2>Evento Desejado (para Troca)</h2>
            <div class="form-group">
                <label for="evento_desejado">Evento:</label>
                <input type="text" class="form-control" id="evento_desejado" name="evento_desejado" required disabled>
            </div>
            <div class="form-group">
                <label for="data_evento_desejado">Data do evento:</label>
                <input type="date" class="form-control" id="data_evento_desejado" name="data_evento_desejado" required disabled>
            </div>
            <hr>

            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="politica" name="politica" required>
                <label class="form-check-label" for="politica">Li e concordo com a Política de Arrependimento, Devolução e Troca de Ingresso da Ingresso Balada</label>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        // Usando jQuery para enviar o formulário via AJAX
        $(document).ready(function () {
            $('#formularioArrependimento').submit(function (e) {
                e.preventDefault(); // Impedir o envio padrão do formulário

                // Coletar os dados do formulário
                var formData = $(this).serialize();

                // Enviar os dados para o script PHP usando Ajax
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function (response) {
                        var data = JSON.parse(response);
                        if (data.status === 'sucesso') {
                            $('#mensagem').html(data.mensagem);
                        } else {
                            alert(data.mensagem);
                        }
                    }
                });

                return false;
            });
        });
    </script>
</body>
</html>
