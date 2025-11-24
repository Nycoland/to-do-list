<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What To Do List</title>
    <style>
        
    body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    max-width: 800px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.5em;
}

h2 {
    color: #34495e;
    font-size: 1.5em;
    margin-top: 30px;
    margin-bottom: 15px;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}

h2 + form {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

h2 + form input[type="text"] {
    flex-grow: 1;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s;
}

h2 + form input[type="text"]:focus {
    border-color: #3498db;
    outline: none;
}

button {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.2s;
    font-size: 14px;
}

h2 + form button {
    background-color: #3498db;
    color: white;
    padding: 12px 25px;
}

h2 + form button:hover {
    background-color: #2980b9;
    transform: translateY(-1px);
}

.tarefa {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fff;
    border: 1px solid #eee;
    margin-bottom: 10px;
    padding: 15px;
    border-radius: 8px;
    transition: box-shadow 0.2s;
}

.tarefa:hover {
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.tarefa span {
    font-size: 16px;
}

.tarefa.concluida {
    background-color: #f8f9fa;
    opacity: 0.8;
}

.tarefa.concluida span {
    text-decoration: line-through;
    color: #95a5a6;
}

.tarefa form {
    display: inline-block;
    margin-left: 5px;
}

button[name="toggle_concluida"] {
    background-color: #2ecc71;
    color: white;
}

button[name="toggle_concluida"]:hover {
    background-color: #27ae60;
}

.tarefa.concluida button[name="toggle_concluida"] {
    background-color: #f1c40f;
}

.tarefa.concluida button[name="toggle_concluida"]:hover {
    background-color: #f39c12;
}

button[name="remover"] {
    background-color: #e74c3c;
}

button[name="remover"]:hover {
    background-color: #c0392b;

}


.mensagem {
    padding: 15px;
    margin: 20px 0;
    border-radius: 6px;
    text-align: center;
    font-weight: 500;
}

.mensagem.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.mensagem.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.mensagem.warning {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}
    </style>
</head>
<body>
    <h1>What To Do List</h1>

    <?php 
    $class_map = [
        '✅' => 'success', 
        '❌' => 'error', 
        '⚠️' => 'warning'
    ];
    $tipo_mensagem = substr($mensagem, 0, 2);
    $class_css = isset($class_map[$tipo_mensagem]) ? $class_map[$tipo_mensagem] : '';

    if (!empty($mensagem)): ?>
        <p class="mensagem <?php echo $class_css; ?>"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <h2>Adicionar Nova Tarefa</h2>
    <form method="POST">
        <input type="text" name="nova_tarefa" placeholder="Digite sua nova tarefa" required size="40" id="campo_nova_tarefa">
        <button type="submit" name="adicionar" id="submit_nova_tarefa">Adicionar</button>
    </form>

    <h2>Minhas Tarefas (Total: <?php echo count($tarefas); ?>)</h2>

    <?php if(empty($tarefas)): ?>
        <p>🎉 Nenhuma tarefa pendente!</p>
    <?php else: ?>
        <?php foreach($tarefas as $tarefa): ?>
            <div class="tarefa <?php echo $tarefa['concluida'] ? 'concluida' : ''; ?>">

                <span><?php echo htmlspecialchars($tarefa['descricao']); ?></span>
                
                <div>
                    <form method="POST">
                        <input type="hidden" name="tarefa_id" value="<?php echo $tarefa['id']; ?>">
                        <input type="hidden" name="status_atual" value="<?php echo $tarefa['concluida']; ?>">
                        <button type="submit" name="toggle_concluida" id="concluir-<?php echo $tarefa['id']; ?>">
                            <?php echo $tarefa['concluida'] ? '🔄 Reabrir' : '✅ Concluir'; ?>
                        </button>
                    </form>
                    
                    <form method="POST">
                        <input type="hidden" name="tarefa_id" value="<?php echo $tarefa['id']; ?>" >
                        <button type="submit" name="remover" style="color: white;" id="excluir-<?php echo $tarefa['id']; ?>">🗑️ Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>