
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('db/config.php');

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Obter dados do formulário
$nome_evento = $_POST['nome_evento'];
$responsavel = $_POST['responsavel'];
$data_evento = $_POST['data_evento'];
$hora_evento = $_POST['hora_evento'];
$descricao_evento = $_POST['descricao_evento'];
$endereco_evento = $_POST['endereco_evento'];
$valor_evento = $_POST['valor_evento'];
$quant_ingressos_venda = $_POST['quant_ingressos_venda'];
$link_video_youtube = $_POST['link_video_youtube'];

// Processar arquivos de imagem
$img_evento_nome = $_FILES['img_evento']['name'];
$banner_evento_nome = $_FILES['banner_evento']['name'];
$img_facebook_evento_nome = $_FILES['img_facebook_evento']['name'];

// Gerar um nome único usando md5 para evitar repetição
$nome_img_evento = md5($img_evento_nome . time()) . '.' . pathinfo($img_evento_nome, PATHINFO_EXTENSION);
$nome_banner_evento = md5($banner_evento_nome . time()) . '.' . pathinfo($banner_evento_nome, PATHINFO_EXTENSION);
$nome_img_facebook_evento = md5($img_facebook_evento_nome . time()) . '.' . pathinfo($img_facebook_evento_nome, PATHINFO_EXTENSION);

move_uploaded_file($_FILES['img_evento']['tmp_name'], 'img/fly/' . $nome_img_evento);
move_uploaded_file($_FILES['banner_evento']['tmp_name'], 'img/banners/' . $nome_banner_evento);
move_uploaded_file($_FILES['img_facebook_evento']['tmp_name'], 'img/facebook/' . $nome_img_facebook_evento);

// Inserir dados no banco de dados
$sql = "INSERT INTO eventos (nome_evento, data_evento, hora_evento, descricao_evento, img_evento, banner_evento, endereco_evento, valor_evento, quant_ingressos_venda, admin_evento, link_video_youtube, img_facebook_evento, cidade_evento, classificacao, hora_fim_evento, estado_evento, local_evento, maps_evento)
        VALUES ('$nome_evento', '$data_evento', '$hora_evento', '$descricao_evento', '$nome_img_evento', '$nome_banner_evento', '$endereco_evento', '$valor_evento', '$quant_ingressos_venda', '$responsavel', '$link_video_youtube', '$nome_img_facebook_evento', '{$_POST['cidade_evento']}', '{$_POST['classificacao']}', '{$_POST['hora_fim_evento']}', '{$_POST['estado_evento']}', '{$_POST['local_evento']}', '{$_POST['maps_evento']}')";

if ($conn->query($sql) === TRUE) {
    echo "Evento cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar evento: " . $conn->error;
}

$conn->close();
?>
