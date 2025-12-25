<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conteúdo Edita Evento</title>
    <!-- Adicione aqui suas importações de CSS e JavaScript, como jQuery -->
    <style>
        /* Estilo para o select */
        #select_evento {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        /* Estilo para o botão */
        #btn_editar_evento {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Estilo para o container do formulário de edição */
        #edita_evento_form_container {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Conteúdo Edita Evento</h2>
        
        <!-- Lista de eventos -->
        <select id="select_evento">
            <option value="">Selecione um evento</option>
        </select>
        
        <!-- Botão para carregar o formulário de edição -->
        <button id="btn_editar_evento">Editar Evento</button>

        <!-- Container para carregar o formulário de edição de evento -->
        <div id="edita_evento_form_container">
            <!-- O formulário de edição de evento será carregado aqui via AJAX -->
        </div>

        <!-- Script jQuery para lidar com as interações -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                // Função para carregar a lista de eventos via AJAX
                function loadListaEventos() {
                    $.ajax({
                        url: 'lista_eventos.php', // URL para obter a lista de eventos
                        type: 'GET',
                        success: function(response) {
                            $('#select_evento').html(response);
                        },
                        error: function() {
                            $('#select_evento').html('<option value="">Erro ao carregar eventos</option>');
                        }
                    });
                }

                // Chama a função para carregar a lista de eventos quando a página carrega
                loadListaEventos();

                // Evento de clique no botão de editar evento
                $('#btn_editar_evento').click(function() {
                    var eventoSelecionado = $('#select_evento').val();
                    if (eventoSelecionado) {
                        // Carrega o formulário de edição do evento selecionado
                        $.ajax({
                            url: 'edita_evento_form.php?evento_id=' + eventoSelecionado,
                            type: 'GET',
                            success: function(response) {
                                $('#edita_evento_form_container').html(response);
                            },
                            error: function() {
                                $('#edita_evento_form_container').html('Erro ao carregar formulário de edição de evento.');
                            }
                        });
                    } else {
                        alert('Selecione um evento primeiro.');
                    }
                });
            });
        </script>
    </div>
</body>
</html>
