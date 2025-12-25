<?php
    session_start();  // Inicia a sessão
    include('db/config.php');

    // Certifique-se de que a variável de sessão 'email' está definida
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        
        $sql = "SELECT * FROM clientes WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $infoCliente = mysqli_fetch_assoc($result);

        } else {
            echo 'Erro na consulta SQL: ' . mysqli_error($conn);
        }
    } else {
        echo 'A variável de sessão "email" não está definida.';
    }
?><div class="conteiner">

        <h3>Cadastrar evento</h3>
        <form class="personal-information" id="eventoForm" action="processar_cadastro_evento.php" method="post" enctype="multipart/form-data">
            <!-- Nome do Evento -->
            <div class="form-group row">
                <label for="nome_evento" class="col-md-3 col-form-label">Nome do Evento <span>*</span></label>
                <div class="col-md-6">
                    <input type="text" name="nome_evento" required class="form-control">
                </div>
            </div>
        
            <!-- Administrador do Evento -->
            <div class="form-group row">
                <label for="responsavel" class="col-md-3 col-form-label">Administrador do Evento <span>*</span></label>
                 <div class="col-md-6">
                    <select name="responsavel" class="form-control">
                        <!-- PHP -->
                        <?php
                        $sql = "SELECT id, nome FROM clientes WHERE nivel_acesso >= 2";
                        $result = mysqli_query($conn, $sql);

                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<option value="' . $row['id'] . '">' . $row['nome'] . '</option>';
                            }
                            mysqli_free_result($result);
                        } else {
                            echo 'Erro na consulta SQL: ' . mysqli_error($conn);
                        }
                        
                        ?>
                        <!-- Fim PHP -->
                    </select>
                </div>
            </div>
        
            <!-- Data do Evento -->
            <div class="form-group row">
                <label for="data_evento" class="col-md-3 col-form-label">Data do Evento <span>*</span></label>
                <div class="col-md-6">
                    <input type="date" name="data_evento" required class="form-control">
                </div>
            </div>
        
            <!-- Hora do Evento -->
            <div class="form-group row">
                <label for="hora_evento" class="col-md-3 col-form-label">Hora do Evento <span>*</span></label>
                <div class="col-md-6">
                    <input type="time" name="hora_evento" required class="form-control">
                </div>
            </div>
                
            <!-- Hora do Fim do Evento -->
            <div class="form-group row">
                <label for="hora_fim_evento" class="col-md-3 col-form-label">Hora do Fim do Evento</label>
                <div class="col-md-6">
                    <input type="time" name="hora_fim_evento" class="form-control">
                </div>
            </div>
                        
            <!-- Classificação -->
            <div class="form-group row">
                <label for="classificacao" class="col-md-3 col-form-label">Classificação idade</label>
                <div class="col-md-6">
                    <input type="text" name="classificacao" class="form-control">
                </div>
            </div>
        
            <!-- Descrição do Evento -->
            <div class="form-group row">
                <label for="descricao_evento" class="col-md-3 col-form-label">Descrição do Evento <span>*</span></label>
                <div class="col-md-6">
                    <textarea name="descricao_evento" required class="form-control"></textarea>
                </div>
            </div>
        
            <!-- Imagem do Evento -->
            <div class="form-group row">
                <label for="img_evento" class="col-md-3 col-form-label">Fly do Evento 1080x1350 <span>*</span></label>
                <div class="col-md-6">
                    <input type="file" name="img_evento" accept="image/*" required class="form-control">
                </div>
            </div>
            <!-- Imagem do Facebook do Evento -->
            <div class="form-group row">
                <label for="img_facebook_evento" class="col-md-3 col-form-label">Imagem Evento Facebook 1280x720</label>
                <div class="col-md-6">
                    <input type="file" name="img_facebook_evento" accept="image/*" class="form-control">
                </div>
            </div>
        
            <!-- Banner do Evento -->
            <div class="form-group row">
                <label for="banner_evento" class="col-md-3 col-form-label">Banner topo do Evento 2500x420<span>*</span></label>
                <div class="col-md-6">
                    <input type="file" name="banner_evento" accept="image/*" required class="form-control">
                </div>
            </div>
        
            <!-- Endereço do Evento -->
            <div class="form-group row">
                <label for="endereco_evento" class="col-md-3 col-form-label">Endereço do Evento <span>*</span></label>
                <div class="col-md-6">
                    <input type="text" name="endereco_evento" required class="form-control">
                </div>
            </div>
                
            <!-- Cidade do Evento -->
            <div class="form-group row">
                <label for="cidade_evento" class="col-md-3 col-form-label">Cidade do Evento</label>
                <div class="col-md-6">
                    <input type="text" name="cidade_evento" class="form-control">
                </div>
            </div>
            
            <!-- Estado do Evento -->
            <div class="form-group row">
                <label for="estado_evento" class="col-md-3 col-form-label">Estado do Evento</label>
                <div class="col-md-6">
                    <input type="text" name="estado_evento" class="form-control">
                </div>
            </div>
        
            <!-- Valor do Evento -->
            <div class="form-group row">
                <label for="valor_evento" class="col-md-3 col-form-label">Valor do Evento <span>*</span></label>
                <div class="col-md-6">
                    <input type="text" name="valor_evento" required class="form-control">
                </div>
            </div>
        
            <!-- Quantidade de Ingressos à Venda -->
            <div class="form-group row">
                <label for="quant_ingressos_venda" class="col-md-3 col-form-label">Quantidade de Ingressos à Venda <span>*</span></label>
                <div class="col-md-6">
                    <input type="number" name="quant_ingressos_venda" required class="form-control">
                </div>
            </div>
        
            <!-- Link do Vídeo do YouTube -->
            <div class="form-group row">
                <label for="link_video_youtube" class="col-md-3 col-form-label">Link do Vídeo do YouTube</label>
                <div class="col-md-6">
                    <input type="text" name="link_video_youtube" class="form-control">
                </div>
            </div>

            <!-- Classificação do Evento -->
            <div class="form-group row">
                <label for="classificacao" class="col-md-3 col-form-label">Classificação do Evento</label>
                <div class="col-md-6">
                    <input type="text" name="classificacao" class="form-control">
                </div>
            </div>
        
            <!-- Local do Evento -->
            <div class="form-group row">
                <label for="local_evento" class="col-md-3 col-form-label">Local do Evento</label>
                <div class="col-md-6">
                    <input type="text" name="local_evento" required class="form-control">
                </div>
            </div>
            
            <!-- Mapa do Evento -->
            <div class="form-group row">
                <label for="maps_evento" class="col-md-3 col-form-label">Mapa do Evento</label>
                <div class="col-md-6">
                    <textarea name="maps_evento" class="form-control"></textarea>
                </div>
            </div>
        
            <!-- Botão de Submissão -->
            <div class="form-group row">
                <div class="col-md-6 offset-md-3">
                    <input type="submit" value="Cadastrar Evento" class="btn btn-primary">
                </div>
            </div>
        </form>
</div>
<script>
        // Intercepta o envio do formulário
        $('#eventoForm').submit(function(e) {
            // Impede o comportamento padrão de envio do formulário
            e.preventDefault();
            // Cria um objeto FormData com os dados do formulário
            var formData = new FormData(this);

            // Envia os dados do formulário para o servidor via AJAX
            $.ajax({
                type: 'POST',
                url: 'processar_cadastro_evento.php',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    // Lida com a resposta do servidor após o envio do formulário
                    alert(response);
                    // Se desejar redirecionar após o sucesso, use window.location.href
                }
            });
        });
        </script>