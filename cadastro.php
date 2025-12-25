<?php

include('includes/header.php');
include('db/config.php');
require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// Processar o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar a conexão
    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    // Coletar dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $rg = $_POST['rg'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cep = $_POST['cep'];
    $sexo = $_POST['sexo'];
    $receber_ofertas = isset($_POST['receber_ofertas']) ? 1 : 0;

    // Gerar token
    $token = md5(uniqid($email, true));
// Gere o hash MD5 da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    // Inserir dados do cliente no banco de dados
    $sql = "INSERT INTO clientes (nome, email, senha telefone, rg, cpf, endereco, cidade, estado, cep, sexo, receber_ofertas, token, validado) 
            VALUES ('$nome', '$email', '$senhaHash','$telefone', '$rg', '$cpf', '$endereco', '$cidade', '$estado', '$cep', '$sexo', '$receber_ofertas', '$token', 1)";
    
        if ($conn->query($sql) === TRUE) {
           // Configuração do PHPMailer
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);;
            try {
                // Configurações do servidor SMTP
                $mail->isSMTP();
                $mail->Host = 'mail.encontrodedjs.com.br';
                $mail->SMTPAuth = true;
                $mail->Username = 'contato@encontrodedjs.com.br';
                $mail->Password = 'jrjc92watr';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;
        
                $mail->setFrom('contato@encontrodedjs.com.br', 'Ingresso Balada');
                $mail->addAddress($email, $nome);             // Adicione o destinatário
        
                // Conteúdo do e-mail
                $mail->isHTML(true);
                $mail->Subject = 'Validação de Conta';
                $mail->Body    = 'Clique no link para validar sua conta: <a href="https://encontrodedjs.com.br/validar.php?token=' . $token . '">Validar Conta</a>';
        
                // Tente enviar o e-mail
                $mail->send();
        
                // Resposta JSON para o AJAX
                $response = array('success' => true, 'message' => 'Cliente cadastrado com sucesso! E-mail de validação enviado.');
                //echo json_encode($response);
            } catch (Exception $e) {
                // Em caso de erro no envio de e-mail
                $error_message = "Erro ao enviar e-mail: {$mail->ErrorInfo}";
                echo "Erro ao cadastrar cliente: {$error_message}";
                
                // Adicione um log adicional
                error_log("Erro ao enviar e-mail: {$error_message}");
            }
        } else {
            // Em caso de erro na consulta ao banco de dados
            $error_message = "Erro ao cadastrar cliente: " . $conn->error;
            echo $error_message;
        }
        
        $conn->close();
    }
?>

<!-- Restante do seu código HTML -->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<form id="cadastroForm" action="#" method="post">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" required>

    <label for="email">E-mail:</label>
    <input type="email" name="email" id="email" required>

    <label for="email">senha:</label>
    <input type="password" name="senha" id="senha" required>
    
    <label for="telefone">Telefone:</label>
    <input type="text" name="telefone" id="telefone" required>

    <label for="rg">RG:</label>
    <input type="text" name="rg" id="rg" required>

    <label for="cpf">CPF:</label>
    <input type="text" name="cpf" id="cpf" required>

    <label for="endereco">Endereço:</label>
    <input type="text" name="endereco" id="endereco" required>
    
    <input type="hidden" name="token" value="<?php echo isset($token) ? $token : ''; ?>">

    <label for="cidade">Cidade:</label>
    <input type="text" name="cidade" id="cidade" required>

    <label for="estado">Estado:</label>
    <input type="text" name="estado" id="estado" required>

    <label for="cep">CEP:</label>
    <input type="text" name="cep" id="cep" required>

    <label for="sexo">Sexo:</label>
    <select name="sexo" id="sexo" required>
        <option value="Masculino">Masculino</option>
        <option value="Feminino">Feminino</option>
        <option value="Outro">Outro</option>
    </select>

    <label for="receber_ofertas">Receber ofertas por e-mail:</label>
    <input type="checkbox" name="receber_ofertas" id="receber_ofertas">

    <input type="hidden" name="token" id="token" value="<?php echo isset($token) ? $token : ''; ?>">
    
    <input type="submit" value="Cadastrar">
</form>

<!-- Restante do código HTML -->

<script>
$(document).ready(function() {
    // Adiciona máscara de CPF
    $('#cpf').mask('000.000.000-00', {reverse: true});

    // Adiciona máscara de CEP
    $('#cep').mask('00000-000');
    
    // Adiciona máscara de TELEFONE
    $('#telefone').mask('(00) 00000-0000');

    // Adiciona máscara de RG (assumindo que seja um número padrão)
    $('#rg').mask('000000000');

    $('#cadastroForm').submit(function(event) {
        event.preventDefault();

        // Coletar dados do formulário
        var nome = $('#nome').val().trim();
        var email = $('#email').val().trim();
        var senha = $('#senha').val().trim();
        var telefone = $('#telefone').val().trim();
        var rg = $('#rg').val().trim();
        var cpf = $('#cpf').val().trim();
        var endereco = $('#endereco').val().trim();
        var cidade = $('#cidade').val().trim();
        var estado = $('#estado').val().trim();
        var cep = $('#cep').val().trim();
        var sexo = $('#sexo').val();
        var receberOfertas = $('#receber_ofertas').prop('checked');

        // Validar campos (adicionar outras validações conforme necessário)

        // Dados para enviar via AJAX
        var formData = {
            nome: nome,
            email: email,
            senha: senha,
            telefone: telefone,
            rg: rg,
            cpf: cpf,
            endereco: endereco,
            cidade: cidade,
            estado: estado,
            cep: cep,
            sexo: sexo,
            receber_ofertas: receberOfertas ? 1 : 0,
            // Adicionar outros campos conforme necessário
        };

        // Enviar dados para o servidor
        $.ajax({
            type: 'POST',
            url: 'processar_cadastro.php',  // Substitua pelo caminho correto do seu script PHP de processamento
            data: formData,
            success: function(response) {
                // Tratar a resposta do servidor (por exemplo, exibir uma mensagem de sucesso)
                console.log(response);
                alert('Cliente cadastrado com sucesso! E-mail de validação enviado.');
                window.location = "/"
            },
            error: function() {
                console.error('Erro na requisição AJAX.');
                alert('Erro ao processar o cadastro.');
            }
        });
    });
});
</script>

</body>
</html>

<?php include('includes/footer.php'); ?>
</body>
</html>