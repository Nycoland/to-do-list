<?php

// 1. CONFIGURAÇÃO
$baseUrl = 'http://localhost:8000';
require_once __DIR__ . '/../config.php';

// Função para simular o envio de formulário (via POST)
function enviarRequisicaoPost($url, $dados) {
    $opcoes = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($dados),
            'ignore_errors' => true
        ]
    ];
    return file_get_contents($url, false, stream_context_create($opcoes));
}

echo "Inicio do teste\n\n";

// --- TESTE 1 ---
echo "1. Criar Tarefa... ";
$nomeTarefa = "Teste " . rand(1000, 9999);

// Ação: Envia POST para criar
enviarRequisicaoPost($baseUrl, ['nova_tarefa' => $nomeTarefa, 'adicionar' => true]);

// Verificação: Busca no banco
$stmt = $conn->prepare("SELECT id FROM tarefas WHERE descricao = ? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("s", $nomeTarefa);
$stmt->execute();
$tarefa = $stmt->get_result()->fetch_assoc();

if ($tarefa) {
    echo "✅ SUCESSO (ID: " . $tarefa['id'] . ")\n";
    $id = $tarefa['id'];
} else {
    die("❌ FALHA\n");
}

// --- TESTE 2 ---
echo "2. Concluir Tarefa... ";

// Ação: Envia POST para concluir
enviarRequisicaoPost($baseUrl, ['tarefa_id' => $id, 'status_atual' => 0, 'toggle_concluida' => true]);

// Verificação: Confere status no banco
$stmt = $conn->prepare("SELECT concluida FROM tarefas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$status = $stmt->get_result()->fetch_assoc()['concluida'];

if ($status == 1) echo "✅ SUCESSO\n";
else die("❌ FALHA\n");

// --- TESTE 3 ---
echo "3. Reabrir Tarefa... ";

// Ação: Envia POST para reabrir (status_atual = 1)
enviarRequisicaoPost($baseUrl, ['tarefa_id' => $id, 'status_atual' => 1, 'toggle_concluida' => true]);

// Verificação: Confere status no banco
$stmt = $conn->prepare("SELECT concluida FROM tarefas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$status = $stmt->get_result()->fetch_assoc()['concluida'];

if ($status == 0) echo "✅ SUCESSO\n";
else die("❌ FALHA\n");

// --- TESTE 4 ---
echo "4. Excluir Tarefa... ";

// Ação: Envia POST para excluir
enviarRequisicaoPost($baseUrl, ['tarefa_id' => $id, 'remover' => true]);

// Verificação: Confere se sumiu do banco
$stmt = $conn->prepare("SELECT id FROM tarefas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->get_result()->num_rows === 0) echo "✅ SUCESSO\n";
else die("❌ FALHA\n");

echo "\nFinalização\n";
?>
