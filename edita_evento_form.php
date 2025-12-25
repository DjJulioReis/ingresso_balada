<?php
    session_start();  // Inicia a sessão
    include('db/config.php');
    // Verificar se o ID do evento foi fornecido
    if (isset($_GET['evento_id'])) {
        $evento_ids = $_GET['evento_id'];
        $sql = "SELECT * FROM eventos WHERE id = $evento_ids";
        $resultado = mysqli_query($conn, $sql);
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $evento = mysqli_fetch_assoc($resultado);
        } else {
            echo 'Evento não encontrado.';
            exit;
        }
        
?>
    <!-- Formulário de edição de evento -->

                        <div class="container">
                        <!-- Aba Cadastro -->
                        <div class="" id="cadastro" role="tabpanel">
                            <form class="personal-information" id="eventoForm" action="processar_edita_evento.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="evento_id" value="<?php echo $evento['id']; ?>"  class="form-control">
                                <!-- Nome do Evento -->
                                <div class="form-group row">
                                    <label for="nome_evento" class="col-md-3 col-form-label">Nome do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <input type="text" name="nome_evento" value="<?php echo $evento['nome_evento']; ?>"  class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Administrador do Evento -->
                                <div class="form-group row">
                                    <label for="admin_evento" class="col-md-3 col-form-label">Administrador do Evento <span>*</span></label>
                                     <div class="col-md-6">
                                        <select name="admin_evento" class="form-control">
                                            <!-- PHP -->
                                            <?php
                                            // Obtém o ID e o nome do administrador do evento
                                            $admin_evento_id = $evento['admin_evento'];
                                            $sql_admin = "SELECT id, nome FROM clientes WHERE id = $admin_evento_id";
                                            $result_admin = mysqli_query($conn, $sql_admin);
                                        
                                            if ($result_admin) {
                                                $row_admin = mysqli_fetch_assoc($result_admin);
                                                $admin_nome = $row_admin['nome'];
                                        
                                                // Exibe o option selecionado com o nome do administrador do evento
                                                echo '<option value="' . $admin_evento_id . '" selected>' . $admin_nome . '</option>';
                                                
                                                // Consulta os outros clientes para preencher o restante das opções
                                                $sql_outros = "SELECT id, nome FROM clientes WHERE nivel_acesso = 2 AND id != $admin_evento_id";
                                                $result_outros = mysqli_query($conn, $sql_outros);
                                        
                                                if ($result_outros) {
                                                    while ($row = mysqli_fetch_assoc($result_outros)) {
                                                        // Exibe os outros clientes como opções
                                                        echo '<option value="' . $row['id'] . '">' . $row['nome'] . '</option>';
                                                    }
                                                    mysqli_free_result($result_outros);
                                                } else {
                                                    echo 'Erro na consulta SQL: ' . mysqli_error($conn);
                                                }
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
                                        <input type="date" name="data_evento"  value="<?php echo $evento['data_evento']; ?>"   class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Hora do Evento -->
                                <div class="form-group row">
                                    <label for="hora_evento" class="col-md-3 col-form-label">Hora do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <input type="time" name="hora_evento" value="<?php echo $evento['hora_evento']; ?>"  class="form-control">
                                    </div>
                                </div>

                                <!-- Hora do Fim do Evento -->
                                <div class="form-group row">
                                    <label for="hora_fim_evento" class="col-md-3 col-form-label">Hora do Fim do Evento</label>
                                    <div class="col-md-6">
                                        <input type="time" name="hora_fim_evento" value="<?php echo $evento['hora_fim_evento']; ?>" class="form-control">
                                    </div>
                                </div>    
                                
                                <!-- classificacao do Evento -->
                                <div class="form-group row">
                                    <label for="classificacao" class="col-md-3 col-form-label">Classificação Idade</label>
                                    <div class="col-md-6">
                                        <input type="text" name="classificacao" value="<?php echo $evento['classificacao']; ?>" class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Descrição do Evento -->
                                <div class="form-group row">
                                    <label for="descricao_evento" class="col-md-3 col-form-label">Descrição do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <textarea name="descricao_evento" class="form-control"><?php echo $evento['descricao_evento']; ?></textarea>
                                    </div>
                                </div>

                                <!-- Imagem do Evento -->
                                <div class="form-group row">
                                    <label for="img_evento" class="col-md-3 col-form-label">Imagem do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <img src="/img/fly/<?php echo $evento['img_evento']; ?>" id="img_preview" alt="Imagem do Evento" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="img_evento" id="img_evento" value="<?php echo $evento['img_evento']; ?>" accept="image/*" class="form-control">
                                    </div>
                                </div>
                                
                                <script>
                                    // Função para exibir a prévia da imagem selecionada
                                    function previewImage(input) {
                                        if (input.files && input.files[0]) {
                                            var reader = new FileReader();
                                            reader.onload = function(e) {
                                                $('#img_preview').attr('src', e.target.result).show();
                                            }
                                            reader.readAsDataURL(input.files[0]);
                                        }
                                    }
                                
                                    // Quando o arquivo de imagem é alterado, chama a função para exibir a prévia
                                    $('#img_evento').change(function() {
                                        previewImage(this);
                                    });
                                </script>
                                
                                <!-- Banner do Evento -->
                                <div class="form-group row">
                                    <label for="banner_evento" class="col-md-3 col-form-label">Banner do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <img src="/img/banners/<?php echo $evento['banner_evento']; ?>" id="banner_preview" alt="Banner do Evento" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="banner_evento" id="banner_evento" value="<?php echo $evento['banner_evento']; ?>" accept="image/*"  class="form-control">
                                    </div>
                                </div>
                                
                                <script>
                                    // Função para exibir a prévia da imagem selecionada
                                    function previewImage(input) {
                                        if (input.files && input.files[0]) {
                                            var reader = new FileReader();
                                            reader.onload = function(e) {
                                                $('#banner_preview').attr('src', e.target.result).show();
                                            }
                                            reader.readAsDataURL(input.files[0]);
                                        }
                                    }
                                
                                    // Quando o arquivo de imagem é alterado, chama a função para exibir a prévia
                                    $('#banner_evento').change(function() {
                                        previewImage(this);
                                    });
                                </script>
                                
                                <!-- Imagem do Facebook do Evento -->
                                <div class="form-group row">
                                    <label for="img_facebook_evento" class="col-md-3 col-form-label">Imagem Evento Facebook</label>
                                    <div class="col-md-6">
                                        <img src="/img/facebook/<?php echo $evento['img_facebook_evento']; ?>" id="facebook_preview" alt="Imagem Evento Facebook" style="max-width: 100px; max-height: 100px;">
                                        <input type="file" name="img_facebook_evento" id="img_facebook_evento"  value="<?php echo $evento['img_facebook_evento']; ?>" accept="image/*" class="form-control">
                                    </div>
                                </div>
                   
                                <script>
                                    // Função para exibir a prévia da imagem selecionada
                                    function previewImage(input) {
                                        if (input.files && input.files[0]) {
                                            var reader = new FileReader();
                                            reader.onload = function(e) {
                                                $('#facebook_preview').attr('src', e.target.result).show();
                                            }
                                            reader.readAsDataURL(input.files[0]);
                                        }
                                    }
                                
                                    // Quando o arquivo de imagem é alterado, chama a função para exibir a prévia
                                    $('#img_facebook_evento').change(function() {
                                        previewImage(this);
                                    });
                                </script>
                                <!-- Endereço do Evento -->
                                <div class="form-group row">
                                    <label for="endereco_evento" class="col-md-3 col-form-label">Endereço do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <input type="text" name="endereco_evento" value="<?php echo $evento['endereco_evento']; ?>"  class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Cidade do Evento -->
                                <div class="form-group row">
                                    <label for="cidade_evento" class="col-md-3 col-form-label">Cidade do Evento</label>
                                    <div class="col-md-6">
                                        <input type="text" name="cidade_evento" value="<?php echo $evento['cidade_evento']; ?>" class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Estado do Evento -->
                                <div class="form-group row">
                                    <label for="estado_evento" class="col-md-3 col-form-label">Estado do Evento</label>
                                    <div class="col-md-6">
                                        <input type="text" name="estado_evento" value="<?php echo $evento['estado_evento']; ?>" class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Valor do Evento -->
                                <div class="form-group row">
                                    <label for="valor_evento" class="col-md-3 col-form-label">Valor do Evento <span>*</span></label>
                                    <div class="col-md-6">
                                        <input type="text" name="valor_evento" value="<?php echo $evento['valor_evento']; ?>"  class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Quantidade de Ingressos à Venda -->
                                <div class="form-group row">
                                    <label for="quant_ingressos_venda" class="col-md-3 col-form-label">Quantidade de Ingressos à Venda <span>*</span></label>
                                    <div class="col-md-6">
                                        <input type="number" name="quant_ingressos_venda" value="<?php echo $evento['quant_ingressos_venda']; ?>"   class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Link do Vídeo do YouTube -->
                                <div class="form-group row">
                                    <label for="link_video_youtube" class="col-md-3 col-form-label">Link do Vídeo do YouTube</label>
                                    <div class="col-md-6">
                                        <input type="text" name="link_video_youtube" value="<?php echo $evento['link_video_youtube']; ?>" class="form-control">
                                    </div>
                                </div>

                                <!-- Local do Evento -->
                                <div class="form-group row">
                                    <label for="local_evento" class="col-md-3 col-form-label">Local do Evento</label>
                                    <div class="col-md-6">
                                        <input type="text" name="local_evento" value="<?php echo $evento['local_evento']; ?>"  class="form-control">
                                    </div>
                                </div>
                    
                                <!-- Mapa do Evento -->
                                <div class="form-group row">
                                    <label for="maps_evento" class="col-md-3 col-form-label">Mapa do Evento</label>
                                    <div class="col-md-6">
                                        <textarea name="maps_evento" class="form-control"><?php echo $evento['maps_evento']; ?></textarea>
                                    </div>
                                </div>
                    
                                <!-- Botão de Submissão -->
                                <div class="form-group row">
                                    <div class="col-md-6 offset-md-3">
                                        <input type="submit" value="Edita Evento" class="btn btn-primary">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
<?php
} else {
    echo 'ID do evento não fornecido.';
}
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#eventoForm').submit(function(e){
        e.preventDefault(); // Impede o envio do formulário padrão
        
        // Serializa os dados do formulário
        var formData = new FormData(this);
        
        $.ajax({
            url: 'processar_edita_evento.php',
            type: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response){
                // Manipula a resposta do servidor
                alert(response);
            },
            error: function(xhr, status, error){
                // Manipula erros
                console.log(xhr.responseText);
            }
        });
    });
});
</script>
