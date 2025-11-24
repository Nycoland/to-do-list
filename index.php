<?php 

/* Lógica principal e interface html do what to do list */

require_once 'config.php';

$mensagem = "";

// CRUD 

// Create - Adicionar nova tarefa

if (isset($_POST['adicionar'])) {
    if(!empty($_POST['nova_tarefa'])) {
        $descricao = $_POST['nova_tarefa'];
        $stmt = $conn->prepare("INSERT INTO tarefas (descricao) VALUES (?)");
        $stmt->bind_param("s", $descricao);

        if ($stmt->execute()) {
            $mensagem = '✅ Tarefa adicionada com sucesso!';
        } else {
            $mensagem = '❌ Erro ao adicionar tarefa.';
        }
        $stmt->close();
    } else {
        $mensagem = '⚠️ Por favor, insira o nome da tarefa.';
    }
}

// Marcar como concluída/pendente
    
if (isset($_POST['toggle_concluida'])) {
    $id = $_POST['tarefa_id'];
    $status = $_POST['status_atual'] == 0 ? 1 : 0;

    $stmt = $conn->prepare("UPDATE tarefas SET concluida = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    $stmt->execute();
    $stmt->close();
}

// Remover tarefa

if (isset($_POST['remover'])) {
    $id = $_POST['tarefa_id'];

    $stmt = $conn->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Ler (recuperar) todas as tarefas

$sql = "SELECT * FROM tarefas ORDER BY id DESC";
$resultado = $conn->query($sql);
$tarefas = [];

if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        $tarefas[] = $row;
    }
}

$conn->close();
require_once 'view.php';
?>