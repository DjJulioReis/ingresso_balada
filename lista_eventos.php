<?php
// Incluir o arquivo de configuração do banco de dados
include('db/config.php');

// Consulta para obter a lista de eventos
$sql = "SELECT id, nome_evento FROM eventos";
$resultado = mysqli_query($conn, $sql);

// Verificar se há resultados e criar as opções para o seletor de eventos
if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($linha = mysqli_fetch_assoc($resultado)) {
        echo '<option value="' . $linha['id'] . '">' . $linha['nome_evento'] . '</option>';
    }
} else {
    echo '<option value="">Nenhum evento encontrado</option>';
}
mysqli_close($conn);
?>