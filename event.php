<!DOCTYPE html>
<html lang="pt-br">

<?php
include('db/config.php');

// Verifica se o parâmetro 'id' está presente na URL
if (isset($_GET['id'])) {
    $event_id = $_GET['id'];

    // Consulta o banco de dados para obter os detalhes do evento
    $sql = "SELECT * FROM eventos WHERE id = $event_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
    } else {
        // Redireciona de volta para a página inicial se o evento não for encontrado
        header('Location: index.php');
        exit();
    }
} else {
    // Redireciona de volta para a página inicial se o parâmetro 'id' não estiver presente
    header('Location: index.php');
    exit();
}
?>

<head>
    <meta charset="UTF-8">
    <meta property=”og:image:hidden” content=”https://ingressobalada.com.br/img/logo.png“/>
    <meta property=”og:image:hidden” content=”https://ingressobalada.com.br/img/fly/<?php echo $event['img_evento']?>“/>
    <meta content='https://ingressobalada.com.br/img/facebook/<?php echo $event['img_facebook_evento']; ?> property='og:image'/>
    <meta property="og:locale:alternate" content="pt_BR">
    <meta property="og:url" content="https://www.Ingressobalada.com.br/event/<?php echo $event['id']; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo $event['nome_evento']; ?>" />
    <meta property="og:description" content="<?php echo $event['descricao_evento']; ?>" />
    <meta property="og:image:" content="https://ingressobalada.com.br/img/facebook/<?php echo $event['img_facebook_evento']; ?>"/>
    <meta property="og:image:alt" content="https://ingressobalada.com.br/img/facebook/<?php echo $event['img_facebook_evento']; ?>"/>
    <meta property="og:image:type" content="image/png" />
    <title><?php echo $event['nome_evento']; ?></title>
    <meta name="language" content="pt-BR">
    <meta name="description" content="<?php echo $event['descricao_evento']; ?>">
    <meta name="robots" content="all">
    <meta name="author" content="Sos Dominios">
    <meta name="keywords"
        content="ingressos, baladas, eventos, curitiba, flashback, rock , funk, eletronica, musica, dj">
</head>

<?php include('includes/header.php');?>

<body>
<img src="https://ingressobalada.com.br/img/facebook/<?php echo $event['img_facebook_evento']; ?>" width="1">
    <!-- Banner -->
    <?php
        $sqlBanners = "SELECT banner_evento FROM eventos WHERE id = $event_id";
        $resultBanners = $conn->query($sqlBanners);

        if ($resultBanners && $resultBanners->num_rows > 0) {
            echo '<div class="banner-container">';
            while ($rowBanner = $resultBanners->fetch_assoc()) {
                $bannerUrl = $rowBanner['banner_evento'];
                if (!empty($bannerUrl)) {
                    echo '<div class="banner">';
                    echo '<img src="/img/banners/' . $bannerUrl . '"?>';
                    echo '</div>';
                }
            }
            echo '</div>';
        }
    ?>
    
    
    <div class="container">
        <!-- Título -->
        <div class="title">
            <h2 style="text-transform: uppercase"><?php echo $event['nome_evento']; ?></h2>
        </div>
        <hr class="style-one">
        <div class="row">
            <div class="col-md-6 ng-scope">
                <h2 class="ev-lc">
                    <i class="fa fa-calendar" aria-hidden="true">
                        <span ng-if="!tagDate" class="ng-binding ng-scope">
                            <div class="">
                                <p>Data: <?php 
                                    $date = new DateTime($event['data_evento']);
                                    $formatted_date = $date->format('d/M/Y (l)');
                                    // Substituir o dia da semana em inglês pelo equivalente em português
                                    $weekday_translation = array(
                                        'Monday' => 'segunda-feira',
                                        'Tuesday' => 'terça-feira',
                                        'Wednesday' => 'quarta-feira',
                                        'Thursday' => 'quinta-feira',
                                        'Friday' => 'sexta-feira',
                                        'Saturday' => 'sábado',
                                        'Sunday' => 'domingo'
                                    );
                                    $formatted_date = strtr($formatted_date, $weekday_translation);
                                    echo $formatted_date; 
                                ?></p>
                            </div>
                        </span>
                    </i>
                </h2>
                <hr class="style-one">
                <h2 class="ev-lc">
                    <span class="ng-binding"><strong>Local: </strong><?php echo $event['local_evento']; ?></span>
                </h2>
                <p><?php echo $event["endereco_evento"]; ?></p>
                <!-- Botão para abrir a div -->
                <button type="button" class="btn btn-primary" id="abrirMapa">
                    Abrir Mapa
                </button>
                <!-- Div oculta que será mostrada -->
                <div id="mapaDiv" style="display: none;">
                    <!-- Contém o iframe do Google Maps -->
                    <iframe src="https://www.google.com/maps/embed?pb=<?php echo $event['maps_evento']; ?>"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <div style="clear:both"></div>
                <hr class="style-one">
                <div class="ev-hr">
                    <div class="ev-hours">
                        <i class="fa fa-clock-o"></i>
                        <div ng-if="!confirmarHorario" class="ng-scope">
                            <p class="ng-binding">
                                <span>Abertura: </span> <?php echo date('H:i', strtotime($event['hora_evento'])); ?>
                            </p>
                            <span>Enceramento: </span> <?php echo date('H:i', strtotime($event['hora_fim_evento'])); ?>
                            </p>
                            <p ng-if="!finalizaHorario" class="ng-binding ng-scope"><span>Evento: </span> <?php echo $event['nome_evento']; ?></p>
                        </div>
                    </div>
                    <div ng-if="event.ageClassification.length > 0" class="ev-classification ng-scope" flow="down"
                        tooltip="16 anos. (Menores acompanhados dos pais, ou responsavel legal).">
                        <p style="margin:0px;"><span>Classificação etária: </span>16</p>
                        <!-- end ngRepeat: age in event.age -->

                        <p style="margin:0px; font-size: 10px" ng-if="janela > 991" class="ng-scope">Passe o mouse
                            para detalhes</p>
                    </div>
                </div>
                <div style="clear:both"></div>
                <div class="row">
                    <div class="col-12 text-center">
                        <a ng-if="event.quantity > 0" ng-click="goToMap()" class="btn btn-success btn-comprar ng-scope"
                            style="max-width: 350px; font-size: 20px; display: inline-flex; align-items: center; justify-content: center;">
                            <span style="margin-right: 5px;"><i class="fa fa-dollar"></i></span>
                            <span>PREÇO E COMPRAR</span>
                        </a>
                    </div>
                </div>
                <div style="clear:both"></div>
                <hr class="style-one btnComprar ng-scope" ng-if="event.groups.length > 0">
                <!-- Preço, Quantidade e Comprar -->
                <div class="row">
                    <div class="col-6">
                        <!-- Conteúdo existente -->
                        <div class="preco">Preço: R$ <?php echo $event['valor_evento']; ?></div>
                        <?php
                        $valor_evento = $event['valor_evento'];
                        $taxa = ($valor_evento <= 50) ? 5 : ($valor_evento * 0.10);
                        ?>
                        <div class="taxa">+ Taxa: R$ <?php echo number_format($taxa, 2); ?></div>
                    </div>
                    <div class="col-6">
                        <!-- Novo Conteúdo -->
                        <div class="botpreco" id="event_<?php echo $event['id']; ?>">
                          <input type="tel" min="1" value="1" class="quantity-input"
                                 id="quantity_<?php echo $event['id']; ?>" 
                                 pattern="\d+" oninput="correctInput(this)"
                                 onchange="updateQuantity(<?php echo $event['id']; ?>)">
                          <a href="#" class="buy-ticket"
                             onclick="addToCart(<?php echo $event['id']; ?>)">Comprar</a>
                        </div>
                    </div>    
                </div>

                <hr class="style-one btnComprar ng-scope" ng-if="event.groups.length > 0">
                <div style="clear:both"></div>
                <div class="descricao-evento" style="display: none;">
                    <p><?php echo $event['descricao_evento']; ?></p>
                </div>
                <button id="mostrarDescricao" class="btn btn-success btn-comprar">Mostrar Descrição do Evento</button>
                <hr class="style-one btnComprar ng-scope" ng-if="event.groups.length > 0">
                <div class="social-buttons">
                    <!-- Facebook -->
                    <a class="social-button"
                        href="https://www.facebook.com/sharer/sharer.php?u=https://ingressobalada.com.br/event/<?php echo $event['id']; ?>"
                        target="_blank" rel="noopener noreferrer">
                        <img src="/img/facebook.png" alt="Facebook">
                    </a>

                    <!-- Twitter -->
                    <a class="social-button twitter"
                        href="https://twitter.com/intent/tweet?url=https://ingressobalada.com.br/event/<?php echo $event['id']; ?>&text=Confira este evento!"
                        target="_blank" rel="noopener noreferrer">
                        <img src="/img/twitter.png" alt="Twitter">
                    </a>

                    <!-- WhatsApp -->
                    <a class="social-button whatsapp"
                        href="whatsapp://send?text=Confira este evento! https://ingressobalada.com.br/event/<?php echo $event['id']; ?>"
                        target="_blank" rel="noopener noreferrer">
                        <img src="/img/whatsapp.png" alt="WhatsApp">
                    </a>
                    <!-- Telegram -->
                    <a href="https://telegram.me/share/url?url=https://ingressobalada.com.br/event/<?php echo $event['id']; ?>"
                        target="_blank" class="social-button telegram" title="Compartilhar no Telegram">
                        <img src="/img/telegram.png" alt="Telegram">
                    </a>

                    <!-- E-mail -->
                    <a href="mailto:?subject=Confira este evento!&body=Veja este evento: https://ingressobalada.com.br/event/<?php echo $event['id']; ?>"
                        class="social-button email" title="Compartilhar por E-mail">
                        <img src="/img/email.png" alt="E-mail">
                    </a>

                    <!-- Pinterest -->
                    <a href="https://pinterest.com/pin/create/button/?url=https://ingressobalada.com.br/event/<?php echo $event['id']; ?>&media=imagem-para-pinterest&description=Descrição-do-evento"
                        target="_blank" class="social-button pinterest" title="Compartilhar no Pinterest">
                        <img src="/img/pinterest.png" alt="Pinterest">
                    </a>
                </div>
                
                
                <div class="facebook" style="margin-top:20px">
                    <img src="/img/facebook/<?php echo $event['img_facebook_evento']; ?>"
                        alt="<?php echo $event['nome_evento']; ?>">
                </div>
                        
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Flyer -->
                        <div class="flyer">
                            <img src="/img/fly/<?php echo $event['img_evento']; ?>"
                                alt="<?php echo $event['nome_evento']; ?>">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <!-- Vídeo -->
                        <div class="video-container">
                            <?php if (!empty($event['link_video_youtube'])) { ?>
                            <iframe src="https://www.youtube.com/embed/<?php echo $event['link_video_youtube']; ?>"
                                frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope;"
                                allowfullscreen=""
                                style="width: 100%; height: 100%; min-height: 300px;">
                            </iframe>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>
    <script>
        // Função para adicionar ao carrinho
        function addToCart(eventId) {
            // Obtém a quantidade do campo de entrada
            const quantity = document.getElementById('quantity_' + eventId).value;

            // Faz uma requisição AJAX para adicionar ao carrinho
            $.ajax({
                url: '/addToCart.php',
                type: 'POST',
                data: {
                    event_id: eventId,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.includes('Você precisa estar logado')) {
                        // Mostra um alerta se o cliente não estiver logado
                        alert(response);
                        // Redireciona para a página de login
                        window.location.href = '/login.php';
                    } else {
                        // Adicionado ao carrinho com sucesso
                        console.log('Adicionado ao carrinho com sucesso');
                        // Redireciona para a página do carrinho
                        window.location.href = '/cart';
                        updateCart();
                    }
                },
                error: function(error) {
                    console.error('Erro na requisição AJAX: ', error);
                }
            });
        }
    </script>
    <script>
        // Adiciona um evento de clique ao botão para mostrar a div
        document.getElementById("abrirMapa").addEventListener("click", function() {
            // Obtém a div do mapa
            var mapaDiv = document.getElementById("mapaDiv");

            // Verifica se a div está oculta
            if (mapaDiv.style.display === "none") {
                // Se estiver oculta, mostra a div
                mapaDiv.style.display = "block";
            } else {
                // Se já estiver visível, oculta a div
                mapaDiv.style.display = "none";
            }
        });
    </script>
    <script>
        // Quando o botão for clicado
        document.getElementById('mostrarDescricao').addEventListener('click', function() {
            // Obtém o elemento da descrição do evento
            var descricaoEvento = document.querySelector('.descricao-evento');

            // Verifica se a descrição está oculta
            if (descricaoEvento.style.display === 'none') {
                // Se estiver oculta, mostra
                descricaoEvento.style.display = 'block';
                // Atualiza o texto do botão
                this.textContent = 'Ocultar Descrição do Evento';
            } else {
                // Se estiver visível, oculta
                descricaoEvento.style.display = 'none';
                // Atualiza o texto do botão
                this.textContent = 'Mostrar Descrição do Evento';
            }
        });
    </script>
    <script>
        function updateQuantity(eventId) {
            // Obtém a quantidade do campo de entrada
            const quantity = document.getElementById('quantity_' + eventId).value;

            // Atualiza o link do botão de compra com a quantidade selecionada
            const buyTicketLink = document.querySelector('.buy-ticket');
            buyTicketLink.href = '/cart?action=add&id=' + eventId + '&quantity=' + quantity;
        }
    </script>
</body>

</html>
