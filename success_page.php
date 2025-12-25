<?php
// Conectar ao banco de dados
include('includes/header.php');

// Obter o ID da preferência da sessão ou parâmetro da URL
$preference_id = $_SESSION['preference_id'] ?? $_GET['preference_id'];

// Buscar o pagamento associado ao ID da preferência
$sql = "SELECT * FROM historico_compras WHERE external_reference = '{$preference_id}'";
$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    $compra = $result->fetch_assoc();
    echo "<h1>Pagamento Concluído com Sucesso</h1>";
    echo "<p>ID do Pagamento: {$compra['id']}</p>";
    echo "<p>Evento: {$compra['nome_evento']}</p>";
    echo "<p>Status: Pago</p>";
} else {
    echo "<h1>Erro: Pedido não encontrado</h1>";
}
?>
