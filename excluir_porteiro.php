<?php

// Verifica se o método da requisição é POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     
    // Verifica se o ID do porteiro foi enviado
    if (isset($_POST['porteiro_id'])) {
        
        // Obtém o ID do porteiro a ser excluído
        $porteiro_id = $_POST['porteiro_id'];

        // Faça a conexão com o banco de dados (substitua essas informações pelos dados reais do seu banco)
        include('db/config.php');

        // Verifica conexão
        if ($conn->connect_error) {
            die("Erro na conexão com o banco de dados: " . $conn->connect_error);
        }

        // Query SQL para excluir o porteiro
        $sql = "DELETE FROM clienteAutenticacao WHERE codUsuario = $porteiro_id";

        if ($conn->query($sql) === TRUE) {
            // Exclusão bem-sucedida
            $response = array("success" => "Porteiro excluído com sucesso");
        } else {
            // Erro ao excluir
            $response = array("error" => "Erro ao excluir porteiro: " . $conn->error);
        }

        // Fecha conexão
        $conn->close();

        // Retorna a resposta como JSON
        echo json_encode($response);

    } else {
        // Retorna mensagem de erro se o ID do porteiro não foi enviado
        echo json_encode(array("error" => "ID do porteiro não foi enviado"));
    }
} else {
    // Retorna mensagem de erro se o método da requisição não for POST
    echo json_encode(array("error" => "Método de requisição não permitido"));
}

?>
