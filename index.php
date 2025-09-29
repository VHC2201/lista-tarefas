<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel ="stylesheet">
    <link ref="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        body {
            background-color: #f4f6f9;
        }

        .task-done {
            text-decoration: line-through;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offser-md-2">

            <div class="card card-primary">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title"><i class="fas fa-tasks me-2"></i>Minha Lista de Tarefas</h3>
            </div>

            <div class="card-body">
                <form id="form-tarefa">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Titulo da Tarefa</label>
                        <input type="text" class="form-control" id="titulo" placeholder="EX: Estudar PHP e Ajax" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição (Opcional)</label>
                        <textarea class="form-control" id="descricao" rows="2" placeholder="Ex: Criar um projeto prático para fixar o conteúdo."></textarea>                    
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        <i class=""fas fa-plus-circle me-2"></i>Adicionar Tarefa
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Tarefas Cadastradas</h3>
            </div>
            <div class="card-body" p-0">
                <ul class="list-group list-group-flush" id="lista-tarefas">          
                </ul>
        </div>
        </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            $(document).ready(function() {
                function carregarTarefas() {
                 $.ajax({
                    url: 'api.php',
                    type: 'GET',
                    data: { acao : 'listar' },
                    dataType: 'json',
                    success: function (tarefas) {
                        $('#lista-tarefas').empty();
                        if (tarefas.length === 0) {
                            $('#lista-tarefas').append('<li class="list-group-item text-center">Nenhuma tarefa cadastrada.</li>');

                        } else {
                            tarefas.forEach(function(tarefa) {
                                let isChecked = tarefa.status === 'concluida' ? 'checked' : '';
                                let taskClass = tarefa.status === 'concluida' ? 'task-done' : '';

                                $('#lista-tarefas').append(`
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <input class="form-check-input me-2 checkbox-status" type="checkbox" data-id="${tarefa.if}" ${isChecked}>
                                        <strong class="${taskClass}">${tarefa.titulo}</strong>
                                        <small class="d-block text-muted ${taskClass}">${tarefa.descricao || ''}</small>
                                    </div>
                                    <button class="btn btn-danger btn-sm btn-excluir" data-id="${tarefa.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </li>
                            `);
                        });
                    }
                }
            });
        }

        carregarTarefas();
        $('#form-tarefa').on('submit', function(e) {
            e.preventDefault();

            let titulo = $('#titulo').val();
            let descricao = $('#descricao').val();

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    acao: 'adicionar',
                    titulo: titulo,
                    descricao: descricao
                },
                success: function() {
                    $('#form-tarefa')[0].reset();
                    carregarTerefas();
                }
            });
        });

        $('#lista-tarefas').on('change', '.checkbox-status', function() {
            let id = $(this).data('id');
            let status = $(this).is(':checked') ? 'concluida' : 'pendente';

            $.ajax({
                url: 'api.php',
                type: 'POST',
                data: {
                    acao: 'atualizar_status',
                    id: id,
                    status: status
                },
                success: function() {
                    carregarTarefas();
                }
            });
        });

        $('#lista-tarefas').on('click', '.btn-excluir', function() {
            if(confirm('Tem certeza que deseja excluir esta tarefa?')) {
                let id = $(this).data('id');

                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    data: {
                        acao: 'excluir',
                        id: id
                    },
                    success: function() {
                        carregarTarefas();
                    }
                });
            }
        });
    });
        </script>
    </body>
</html>