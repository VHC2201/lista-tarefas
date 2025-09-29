<?php

require_once 'db.php';

header('Content-Type: application/json');

$acao = $_POST['acao']??$_GET['acao'] ?? '';

switch ($acao) {
    case 'listar':
        $stmt = $pdo->query("SELECT * FROM tarefas ORDER BY status ASC, data_criacao DESC");
        $tarefas = $stmt->fetchAll();
        echo json_encode($tarefas);
        break;

    case 'adicionar':
        $titulo = $_POST['titulo'] ?? '';
        $descricao = $_POST['descricao'] ?? '';

        if (empty($titulo)) {
            echo json_encode(['status' => 'erro', 'mensagem' => 'O titulo é obrigatório.']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao) VALUES (?, ?");
        $stmt->execute([$titulos, $descricao]);

        echo json_encode(['status' => 'sucesso', 'mensagem' => $pdo->lastInsertId()]);
        break;

    case 'atualizar_status':
        $id = $POST['id'] ?? 0;
        
        $stmt = $pdo->prepare("DELETE FREOM tarefas WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['status' =>'sucesso']);
        break;

        default:
            echo json_encode(['status' => 'erro', 'mensagem' => 'Ação inválida.']);
            break; 
}

?>