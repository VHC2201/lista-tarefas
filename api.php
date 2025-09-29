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
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)");
        $stmt->execute([$titulo, $descricao]);

        echo json_encode(['status' => 'sucesso', 'id' => $pdo->lastInsertId()]);
        break;

    case 'atualizar_status':
        
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? 'pendente';
        
        $stmt = $pdo->prepare("UPDATE tarefas SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        echo json_encode(['status' => 'sucesso']);
        break;

    case 'excluir':
        $id = $_POST['id'] ?? 0;
        
        $stmt = $pdo->prepare("DELETE FREOM tarefas WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['status' =>'sucesso']);
        break;

        default:
            echo json_encode(['status' => 'erro', 'mensagem' => 'Ação inválida.']);
            break; 
}

?>