<?php
session_start();

include('db/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = verificarCredenciais($conn, $email, $senha);

    if ($usuario) {
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['email'] = $email;

        // Inclua o nome do cliente na sessão
        $_SESSION['nome_cliente'] = $usuario['nome'];

        // Inclua o nível de acesso na sessão
        $_SESSION['nivel_acesso'] = $usuario['nivel_acesso'];
        
        echo 'success';
        
    } else {
        echo 'Credenciais inválidas. Tente novamente.';
    }

    mysqli_close($conn);
}

function verificarCredenciais($conn, $email, $senha)
{
    // Use prepared statements para evitar SQL injection
    $sql = "SELECT * FROM clientes WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($senha, $usuario['senha'])) {
            return $usuario; // Retorna o usuário encontrado
        }
    }

    return false;
}
?>
