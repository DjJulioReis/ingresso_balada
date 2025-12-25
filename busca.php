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
    <?php 
        include('includes/header.php');
        
        // Parâmetro de busca
        $q = '';

        if (isset($_GET['search']) && !empty($_GET['search'])) {
          // O valor de $_GET['search'] existe e não está vazio
          $q = $_GET['search'];
        }
        
        // Montando a consulta LIKE
        $sql = "SELECT * FROM eventos WHERE ";
        $whereConditions = [];
        
        // Pesquisando em várias colunas
        $search_fields = array("nome_evento", "descricao_evento", "cidade_evento", "local_evento", "id");
        foreach ($search_fields as $field) {
          $whereConditions[] = "$field LIKE '%$q%'";
        }
        
        // Combinando as condições com OR
        $sql .= implode(" OR ", $whereConditions);
        
        // Ordenando por data do evento
        $sql .= " ORDER BY data_evento";
        
        // Executa a consulta
        $result = $conn->query($sql);
        
        echo '<div class="container">';
    
            if ($result->num_rows > 0) {
              echo '<ul class="events-list">';
              $eventosEncontrados = false;
              while ($row = $result->fetch_assoc()) {
                // Verifica se a data do evento é futura
                if (strtotime($row['data_evento']) >= strtotime('today')) {
                    // Formatando a data para o formato brasileiro
                    $data_evento_formatada = date('d/m/Y', strtotime($row['data_evento']));

                    echo '<li class="event">';
                    echo '<a href="/event/' . $row['id'] . '" class="buy-ticket">';
                    echo '<img src="/img/fly/' . $row['img_evento'] . '" alt="' . $row['nome_evento'] . '">';
                    echo '<div class="linkevento"><h3 id="titulo">' . $row['nome_evento'] . '</h3>';
                    echo '<p>Data: ' . $data_evento_formatada . '</p>';
                    echo '<p>Preço: R$ ' . $row['valor_evento'] . '</p></div>';
                    echo '</a></li>';
                    $eventosEncontrados = true;
                }
              }
              echo '</ul>';
              
              if (!$eventosEncontrados) {
                echo '<p class="no-events-msg">Não há eventos futuros disponíveis.</p>';
              }
            } else {
              echo '<p class="no-events-msg">Nenhum evento encontrado com a pesquisa informada.</p>';
            }
        echo'</div>';
    ?>

</body>
</html>
