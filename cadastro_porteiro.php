<?php

// Verifica se a requisição é do tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtém os dados do corpo da solicitação POST 
    $nome = $_POST['nome']; // Nome do porteiro
    $senha2 = $_POST['senha'];
    $clienteId = $_POST['cliente_id']; // Código do cliente
    $eventoId = $_POST['evento_id'];   // Código do evento selecionado pelo cliente

    // Faça a conexão com o banco de dados (substitua essas informações pelos dados reais do seu banco)
    include('db/config.php');

    // Verifica se a conexão foi estabelecida com sucesso
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    // Gera o hash Bcrypt usando $2b$ como prefixo
    $senhaHash = password_hash($senha2, PASSWORD_DEFAULT);

    // Adiciona logs para verificar o hash gerado 
    error_log("Senha fornecida para hash: $senha2");
    error_log("Hash gerado: $senhaHash");

    // Insira os dados na tabela de porteiros (substitua pelo nome real da sua tabela)
    $insertSql = "INSERT INTO clienteAutenticacao (nome, senha, cliente, evento) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSql);

    // Verifica se a preparação da consulta foi bem-sucedida
    if ($stmt === FALSE) {
        die("Erro na preparação da consulta: " . $conn->error);
    }

    // Associa os parâmetros da consulta com os valores
    $stmt->bind_param("ssii", $nome, $senhaHash, $clienteId, $eventoId);
    
    // Executa a consulta
    if ($stmt->execute()) {
        // Se a inserção foi bem-sucedida
        $response = array("status" => true, "message" => "Porteiro cadastrado com sucesso!");
        echo json_encode($response);
    } else {
        // Se houver um erro na inserção
        $response = array("status" => false, "message" => "Erro ao cadastrar porteiro: " . $stmt->error);
        echo json_encode($response);
    }
    
    // Fecha a conexão com o banco de dados
    $stmt->close();
    $conn->close();
    
} else {
    // Se a requisição não for do tipo POST, retorna um erro
    http_response_code(405); // Método não permitido
    die("Método não permitido. Use POST.");
}
?>
