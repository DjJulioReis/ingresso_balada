<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Seu Site de Ingressos</title>
    <!-- Inclua o Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Carregue a versão completa do jQuery -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
</head>
<body>
    <?php include('includes/header.php'); ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Login</div>
                    <div class="card-body">
                        <form id="loginForm">
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="senha">Senha:</label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                            </div>
                            <button type="button" class="btn btn-primary" id="btnEntrar">Entrar</button>
                        </form>
                    </div>
                    <p style="text-align: center;"><a href="/cadastro" id="dropdown2" aria-expanded="false">Ainda não tem Cadastro? Clique aqui!</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    $(document).ready(function() {
        // Intercepta o envio do formulário
        $('#btnEntrar').click(function() {
            var email = $('#email').val();
            var senha = $('#senha').val();
    
            // Envia os dados do formulário usando AJAX
            $.ajax({
                type: 'POST',
                url: 'login_process.php',
                data: { email: email, senha: senha },
                success: function(response) {
                    window.location.href = "/";
                    // Se o login for bem-sucedido, redireciona para index.php
                    if (response === 'success') {
                        window.location.href = "/";
                    } else {
                        // Se houver um erro, exibe a mensagem de erro
                        alert(response);
                        window.location.href = "/login"
                    }
                }
            });
        });
    });
    </script>

</body>
</html>
