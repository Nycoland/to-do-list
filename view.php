<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What To Do List</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 0 auto; 
            padding: 20px;
        }
        .tarefa { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #eee; 
            padding: 10px 0; 
        }
        .tarefa.concluida span { 
            text-decoration: line-through; 
            color: #888; 
        }
        .mensagem { 
            padding: 10px; 
            margin-top: 10px; 
            border-radius: 4px; 
        }
        .mensagem.success { 
            background-color: #d4edda; 
            color: #155724; 
        }
        .mensagem.error { 
            background-color: #f8d7da; 
            color: #721c24; 
        }
        .mensagem.warning { 
            background-color: #fff3cd; 
            color: #856404; 
        }
        form { 
            display: inline; 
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

    <h2>Adiconar Nova Tarefa</h2>
    <form method="POST">
        <input type="text" name="nova_tarefa" placeholder="Digite sua nova tarefa" required size="40">
        <button type="submit" name="adicionar">Adicionar</button>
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
                        <button type="submit" name="toggle_concluida">
                            <?php echo $tarefa['concluida'] ? '🔄 Reabrir' : '✅ Concluir'; ?>
                        </button>
                    </form>
                    
                    <form method="POST">
                        <input type="hidden" name="tarefa_id" value="<?php echo $tarefa['id']; ?>">
                        <button type="submit" name="remover" style="color: red;">🗑️ Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>