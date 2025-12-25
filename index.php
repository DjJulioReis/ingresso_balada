<?php 
include('db/config.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Seu Site de Ingressos</title>
</head>

<body>
    <?php include('includes/header.php'); ?>
    
        <div class="container">
            <div class="banner-carousel">
                <?php
                    $dataAtual = date('Y-m-d');
                    $mesAtual = date('Y-m');

                    $sqlBanners = "SELECT eventos.banner_evento, eventos.nome_evento, eventos.id
                                    FROM eventos
                                    WHERE eventos.data_evento >= '$dataAtual' AND eventos.banner_evento IS NOT NULL
                                    ORDER BY eventos.data_evento DESC";
                    $resultBanners = $conn->query($sqlBanners);
                    
                    if ($resultBanners->num_rows > 0) {
                        echo '<ul class="slick-carousel">';
                        while ($rowBanner = $resultBanners->fetch_assoc()) {
                            echo '<li class="banner-item">';
                            echo '<a href="event/' . $rowBanner['id'] . '">';
                            echo '<img class="banner-image" src="img/banners/' . $rowBanner['banner_evento'] . '" alt="' . $rowBanner['nome_evento'] . '">';
                            echo '</a>';
                            echo '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo '<p>Nenhum banner disponível.</p>';
                    }
                ?>
            </div>

        <?php
            $sql = "SELECT * FROM eventos WHERE data_evento >= '$dataAtual' ORDER BY data_evento";
            $result = $conn->query($sql);
        
            if ($result->num_rows > 0) {
                echo '<ul class="events-list">';
                while ($row = $result->fetch_assoc()) {
                    // Formata a data para o padrão brasileiro (dd/mm/YYYY)
                    $data_evento_formatada = date('d/m/Y', strtotime($row['data_evento']));
                    
                    echo '<li class="event">';
                    echo '<a href="event/' . $row['id'] . '" class="buy-ticket">';
                    echo '<img src="/img/fly/' . $row['img_evento'] . '" alt="' . $row['nome_evento'] . '">';
                    echo '<div class="linkevento"><h3 id="titulo">' . $row['nome_evento'] . '</h3>';
                    echo '<p>Data: ' . $data_evento_formatada . '</p>';
                    echo '<p>Preço: R$ ' . $row['valor_evento'] . '</p></div>';
                    echo '</a></li>';
                }
                echo '</ul>';
            } else {
                echo '<p class="no-events-msg">Nenhum evento disponível no momento. Volte em breve!</p>';
            }
        ?>
    </div>

    <?php include('includes/footer.php'); ?>

<script>
    $(document).ready(function(){
        $('.slick-carousel').slick({
            dots: false,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 3000,
            slidesToShow: 1,
            slidesToScroll: 1
        });
    });
</script>
</body>

</html>
