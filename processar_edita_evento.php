<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('db/config.php');

echo "Início do script<br>";

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Formulário enviado<br>";
    // Verificar se todos os campos necessários estão presentes no formulário
    $campos_faltando = [];

    // Verificar os campos obrigatórios
    $campos_obrigatorios = array(
        // Campos obrigatórios aqui...
    );

    foreach ($campos_obrigatorios as $campo => $nome_campo) {
        // Verificação dos campos obrigatórios aqui...
    }

    // Se houver campos faltando, exiba a mensagem de erro
    if (!empty($campos_faltando)) {
        echo "Todos os campos obrigatórios devem ser preenchidos. Campos faltando: " . implode(', ', $campos_faltando);
    } else {
        echo "Todos os campos preenchidos<br>";
        // Todos os campos obrigatórios foram preenchidos, continuar com o processamento do formulário
        // Obter o ID do evento, se estiver presente
        $evento_id = isset($_POST['evento_id']) ? $_POST['evento_id'] : null;

        // Verificar se o ID do evento foi fornecido
        if ($evento_id === null) {
            echo "ID do evento não fornecido.";
            exit;
        }

        // Obter os dados do formulário
        $nome_evento = $_POST['nome_evento'];
        $admin_evento = $_POST['admin_evento'];
        $data_evento = $_POST['data_evento'];
        $hora_evento = $_POST['hora_evento'];
        $descricao_evento = $_POST['descricao_evento'];
        $endereco_evento = $_POST['endereco_evento'];
        $valor_evento = $_POST['valor_evento'];
        $quant_ingressos_venda = $_POST['quant_ingressos_venda'];
        $link_video_youtube = isset($_POST['link_video_youtube']) ? $_POST['link_video_youtube'] : null;
        $cidade_evento = $_POST['cidade_evento'];
        $classificacao = $_POST['classificacao'];
        $hora_fim_evento = $_POST['hora_fim_evento'];
        $estado_evento = $_POST['estado_evento'];
        $local_evento = $_POST['local_evento'];
        $maps_evento = $_POST['maps_evento'];

        // Manipulação das imagens
        $target_dir = "img/";

        // Verificar se os arquivos de imagem foram enviados
        $img_evento_vazio = empty($_FILES['img_evento']['name']);
        $banner_evento_vazio = empty($_FILES['banner_evento']['name']);
        $img_facebook_evento_vazio = empty($_FILES['img_facebook_evento']['name']);

        // Obter os nomes dos arquivos de imagem no banco de dados
        $sql_select_img_evento = "SELECT img_evento FROM eventos WHERE id = $evento_id";
        $sql_select_banner_evento = "SELECT banner_evento FROM eventos WHERE id = $evento_id";
        $sql_select_img_facebook_evento = "SELECT img_facebook_evento FROM eventos WHERE id = $evento_id";

        $result_img_evento = mysqli_query($conn, $sql_select_img_evento);
        $result_banner_evento = mysqli_query($conn, $sql_select_banner_evento);
        $result_img_facebook_evento = mysqli_query($conn, $sql_select_img_facebook_evento);

        $img_evento_db = mysqli_fetch_assoc($result_img_evento)['img_evento'];
        $banner_evento_db = mysqli_fetch_assoc($result_banner_evento)['banner_evento'];
        $img_facebook_evento_db = mysqli_fetch_assoc($result_img_facebook_evento)['img_facebook_evento'];

        // Verificar se houve alteração nos campos de imagem e definir os caminhos dos arquivos
        $img_evento_path = $img_evento_db;
        $banner_evento_path = $banner_evento_db;
        $img_facebook_evento_path = $img_facebook_evento_db;

if (!$img_evento_vazio && $_FILES['img_evento']['name'] !== $img_evento_db) {
    $nome_img_evento = md5($_FILES['img_evento']["name"] . time()) . '.' . pathinfo($_FILES['img_evento']["name"], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['img_evento']["tmp_name"], 'img/fly/' . $nome_img_evento);
    // Salvar apenas o nome do arquivo no banco de dados
    $img_evento_path = $nome_img_evento; // Ajuste aqui
}

if (!$banner_evento_vazio && $_FILES['banner_evento']['name'] !== $banner_evento_db) {
    $nome_banner_evento = md5($_FILES['banner_evento']["name"] . time()) . '.' . pathinfo($_FILES['banner_evento']["name"], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['banner_evento']["tmp_name"], 'img/banners/' . $nome_banner_evento);
    // Salvar apenas o nome do arquivo no banco de dados
    $banner_evento_path = $nome_banner_evento; // Ajuste aqui
}

if (!$img_facebook_evento_vazio && $_FILES['img_facebook_evento']['name'] !== $img_facebook_evento_db) {
    $nome_img_facebook_evento = md5($_FILES['img_facebook_evento']["name"] . time()) . '.' . pathinfo($_FILES['img_facebook_evento']["name"], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['img_facebook_evento']["tmp_name"], 'img/facebook/' . $nome_img_facebook_evento);
    // Salvar apenas o nome do arquivo no banco de dados
    $img_facebook_evento_path = $nome_img_facebook_evento; // Ajuste aqui
}


        // Atualizar o evento no banco de dados
        $sql = "UPDATE eventos SET 
                nome_evento = '$nome_evento', 
                admin_evento = $admin_evento,
                data_evento = '$data_evento', 
                hora_evento = '$hora_evento', 
                descricao_evento = '$descricao_evento', 
                img_evento = '$img_evento_path', 
                banner_evento = '$banner_evento_path', 
                endereco_evento = '$endereco_evento', 
                valor_evento = '$valor_evento', 
                quant_ingressos_venda = $quant_ingressos_venda, 
                admin_evento = '$admin_evento', 
                link_video_youtube = '$link_video_youtube', 
                img_facebook_evento = '$img_facebook_evento_path', 
                cidade_evento = '$cidade_evento', 
                classificacao = '$classificacao', 
                hora_fim_evento = '$hora_fim_evento', 
                estado_evento = '$estado_evento', 
                local_evento = '$local_evento', 
                maps_evento = '$maps_evento'
                WHERE id = $evento_id";

        if (mysqli_query($conn, $sql)) {
            echo "Evento atualizado com sucesso.";
        } else {
            echo "Erro ao atualizar evento: " . mysqli_error($conn);
        }
    }
} else {
    echo "O formulário não foi submetido corretamente.";
}
?>
