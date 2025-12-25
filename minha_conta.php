<?php
    include('includes/header.php'); 
    include('db/config.php');
    
    // Verificar se o usuário está logado
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        // Redirecionar para a página de login se não estiver logado
        header("Location: login.php");
        exit;
    }

    // Certifique-se de que a variável de sessão 'email' está definida
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        
        $sql = "SELECT * FROM clientes WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $infoCliente = mysqli_fetch_assoc($result);
        } else {
            echo 'Erro na consulta SQL: ' . mysqli_error($conn);
        }
    } else {
        echo 'A variável de sessão "email" não está definida.';
    }
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Ingresso Balada | Minha Conta </title>
</head>
<body>
    <nav class="breadcrumb-section theme1 bg-lighten2 pt-30 pb-30">
        <!-- Seu código de navegação aqui -->
    </nav>
    
    <div class="my-account pt-80 pb-50">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="title text-capitalize mb-30 pb-25">Minha Conta</h3>
                </div>

                <!-- Menu -->
                <div class="col-lg-3 col-12 mb-30">
                    <div class="myaccount-tab-menu nav" role="tablist">
                        <a href="#myaccountContent" data-url="conteudo_painel.php" data-toggle="tab"><i class="fas fa-tachometer-alt"></i> Painel</a>
                        <a href="#myaccountContent" data-url="minhas_compras_content.php" data-toggle="tab"><i class="fa fa-cart-arrow-down"></i> Minhas Compras</a> 
                        <a href="#myaccountContent" data-url="conteudo_endereco.php" data-toggle="tab"><i class="fa fa-map-marker"></i> Endereço</a>
                        <?php 
                            if (isset($_SESSION['nivel_acesso']) && $_SESSION['nivel_acesso'] == 3) {
                        ?>
                            <a href="#myaccountContent" style="color:#256a9a;background-color:#000;" data-toggle="tab"><i class="fas fa-tools"></i> Administração</a>
                            <a href="#myaccountContent" data-url="conteudo_cadastro_evento.php" data-toggle="tab"><i class="fas fa-wrench"></i> Cadastrar Evento</a>
                            <a href="#myaccountContent" data-url="conteudo_edita_evento.php" data-toggle="tab"><i class="fas fa-screwdriver"></i> Editar Evento</a>
                            <a href="#myaccountContent" data-url="conteudo_relatorio_evento.php" data-toggle="tab"><i class="fas fa-file-signature"></i> Relatórios</a>
                        <?php 
                            } 
                        ?>
                        <?php 
                            if (isset($_SESSION['nivel_acesso']) && $_SESSION['nivel_acesso'] == 2) {
                        ?>
                        <a href="#myaccountContent"data-url="conteudo_relatorio_evento.php" data-toggle="tab"><i class="fas fa-file-signature"></i> Relatórios</a>
                        <?php 
                            } 
                        ?>
                        <a href="#myaccountContent" data-url="conteudo_meus_dados.php" data-toggle="tab"><i class="fa fa-user"></i> Dados de Registro</a>
                        <a href="#myaccountContent" data-url="sair.php"><i class="fa fa-sign-out"></i> Sair</a>
                        <!-- Adicione as outras abas aqui -->
                    </div>
                </div>

                <!-- Conteúdo das abas -->
                <div class="col-lg-9 col-12 mb-30">
                    <div class="tab-content" id="myaccountContent">
                        <!-- O conteúdo das abas será carregado dinamicamente via AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>
    
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        // Função para carregar o conteúdo da aba via AJAX
        function loadTabContent(tabId, url) {
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $(tabId).html(response);
                },
                error: function() {
                    $(tabId).html('<p>Erro ao carregar o conteúdo.</p>');
                }
            });
        }

        // Adiciona um evento de clique aos links do menu
        $('.myaccount-tab-menu a').on('click', function(e) {
            // Impede o comportamento padrão de clique nos links
            e.preventDefault();
            // Obtém o ID da aba e o URL correspondentes ao link clicado
            var tabId = $(this).attr('href');
            var dataUrl = $(this).data('url');

            // Remove a classe 'show' de todas as abas
            $('.tab-pane').removeClass('show active');
            // Adiciona a classe 'show' à aba correspondente ao link clicado
            $(tabId).addClass('show active');

            // Remove a classe 'active' de todos os links do menu
            $('.myaccount-tab-menu a').removeClass('active');
            // Adiciona a classe 'active' ao link clicado
            $(this).addClass('active');

            // Carrega o conteúdo da aba via AJAX se o URL estiver definido
            if (dataUrl) {
                loadTabContent(tabId, dataUrl);
            }
        });
    });
</script>

</body>
</html>
