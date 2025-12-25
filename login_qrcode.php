<?php

// Verifica se a requisição é do tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtém os dados do corpo da solicitação POST
    $nome = $_POST['email']; // Aqui, $_POST['email'] contém o nome do cliente, não o e-mail
    $pwd = $_POST['senha'];

    // Faça a conexão com o banco de dados (substitua essas informações pelos dados reais do seu banco)
    include('../db/config.php');

    // Verifica se a conexão foi estabelecida com sucesso
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);  
    }

    // Verifica as credenciais na tabela clientes usando o e-mail como parâmetro inicial
    $checkSqlClientes = "SELECT id, senha, nivel_acesso, nome FROM clientes WHERE email = ?";
    $stmtClientes = $conn->prepare($checkSqlClientes);

    // Verifique se a preparação da consulta foi bem-sucedida
    if ($stmtClientes === FALSE) {
        die("Erro na preparação da consulta: " . $conn->error);
    }

    // Associe os parâmetros da consulta com os valores
    $stmtClientes->bind_param("s", $nome);

    // Execute a consulta
    $stmtClientes->execute();

    // Obtenha o resultado da consulta
    $resultClientes = $stmtClientes->get_result();

    // Verifique se encontrou resultados pelo e-mail na tabela clientes
    if ($resultClientes->num_rows > 0) {
        // Se encontrou resultados pelo e-mail, pegue o primeiro registro
        $rowClientes = $resultClientes->fetch_assoc();
        $codCliente = $rowClientes['id'];
        $hashSenhaClientes = $rowClientes['senha'];
        $nivelAcessoClientes = $rowClientes['nivel_acesso'];
        $nomeCliente = $rowClientes['nome'];

        // Verifique a senha na tabela clientes
        if (password_verify($pwd, $hashSenhaClientes)) {
            // Resposta bem-sucedida para usuários com nível de acesso maior que 2
            echo "true||$codCliente|$nivelAcessoClientes|$nomeCliente|";
            error_log("Código do cliente autenticado: $codCliente com nível de acesso: $nivelAcessoClientes");
        } else {
            // Senha inválida
            echo "false";
            error_log("Não autenticou para clientes");
        }
    } else {
        // Verifica as credenciais na tabela clienteAutenticacao apenas pelo nome
        $checkSqlAuthByName = "SELECT evento, cliente, nivel_acesso, senha FROM clienteAutenticacao WHERE nome = ?";
        $stmtAuthByName = $conn->prepare($checkSqlAuthByName);

        // Verifique se a preparação da consulta foi bem-sucedida
        if ($stmtAuthByName === FALSE) {
            die("Erro na preparação da consulta: " . $conn->error);
        }

        // Associe os parâmetros da consulta com os valores
        $stmtAuthByName->bind_param("s", $nome); // Aqui, '$nome' representa o nome do cliente

        // Execute a consulta
        $stmtAuthByName->execute();

        // Obtenha o resultado da consulta
        $resultAuthByName = $stmtAuthByName->get_result();

        // Verifique se encontrou resultados na tabela clienteAutenticacao pelo nome
        if ($resultAuthByName->num_rows > 0) {
            // Se encontrou resultados na tabela clienteAutenticacao, pegue o primeiro registro
            $rowAuthByName = $resultAuthByName->fetch_assoc();
            $evento = $rowAuthByName['evento'];
            $cliente = $rowAuthByName['cliente'];
            $nivelAcessoAuth = $rowAuthByName['nivel_acesso'];
            $hashSenhaAuth = $rowAuthByName['senha'];
            
            // Log para verificação das senhas
            error_log("Senha fornecida: $pwd");
            error_log("Hash armazenado: $hashSenhaAuth");

            // Verifique a senha na tabela clienteAutenticacao
            if (password_verify($pwd, $hashSenhaAuth)) {
                // Resposta bem-sucedida para usuários com nível de acesso 2 ou menor
                echo "true|$evento|$cliente|$nivelAcessoAuth|";
                error_log("Usuário autenticado pelo nome: $nome");
                error_log("Evento: $evento");
                error_log("Cliente: $cliente");
                error_log("Nível de acesso: $nivelAcessoAuth");
            } else {
                // Senha inválida na tabela clienteAutenticacao
                echo "false";
                error_log("Não autenticou para clienteAutenticacao");
            }
        } else {
            // Credenciais inválidas na tabela clienteAutenticacao pelo nome
            echo "false";
        }

        // Fecha a consulta
        $stmtAuthByName->close();
    }

    // Fecha a consulta
    $stmtClientes->close();
    $conn->close();

} else {
    // Se a requisição não for do tipo POST, retorna um erro
    http_response_code(405); // Método não permitido
    die("Método não permitido. Use POST.");
}
?>
