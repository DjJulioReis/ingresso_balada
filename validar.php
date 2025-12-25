<?php
include('db/config.php');

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verifique o token no banco de dados
    $checkTokenSql = "SELECT * FROM clientes WHERE token = '$token' AND validado = 0";
    $result = $conn->query($checkTokenSql);

    if ($result->num_rows > 0) {
        // Token válido, marque a conta como validada
        $updateValidatedSql = "UPDATE clientes SET token = null, validado = 1 WHERE token = '$token'";
        $conn->query($updateValidatedSql);

        // Mensagem de sucesso e ícone de ok em uma div
        echo '<div style="background-color: #4CAF50; color: white; padding: 20px; text-align: center;">';
        echo '<p>Conta validada com sucesso! Seu e-mail foi validado. <span style="font-size: 24px;">&#10004;</span></p>';
        echo '</div>';
    } else {
        // Mensagem indicando que o email já foi validado
        echo '<div style="background-color: #4CAF50; color: white; padding: 20px; text-align: center;">';
        echo '<p>Seu e-mail já foi validado anteriormente. <span style="font-size: 24px;">&#10004;</span></p>';
        echo '</div>';
    }

    // Aguarde alguns segundos antes de redirecionar para o índice
    header("refresh:5;url=index.php");
} else {
    echo "Token não fornecido.";
}

$conn->close();
?>
