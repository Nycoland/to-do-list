# Funcionalidade: Lista de Tarefas (To-Do List)
# Como um usuário, quero gerenciar minhas tarefas para organizar meu dia.

Cenário: Adicionar Tarefa
 Dado que estou na página principal
 Quando digito "Estudar PHP" e clico em "Adicionar"
 Então a tarefa "Estudar PHP" deve aparecer na lista

Cenário: Concluir Tarefa
 Dado que tenho uma tarefa pendente
 Quando clico em "Concluir"
 Então a tarefa deve ficar riscada (concluída)

Cenário: Reabrir Tarefa
 Dado que tenho uma tarefa concluída
 Quando clico em "Reabrir"
 Então a tarefa deve voltar ao normal (pendente)

Cenário: Excluir Tarefa
 Dado que tenho uma tarefa na lista
 Quando clico em "Excluir"
 Então a tarefa deve desaparecer da lista

Cenário: Excluir Tarefa com Confirmação de Sucesso
 Dado que tenho uma tarefa na lista
 Quando clico em "Excluir"
 Então devo ver a mensagem "Tarefa excluída com sucesso"

Cenário: Tentar Adicionar Tarefa com Descrição Muito Longa
 Dado que estou na página principal
 Quando digito uma descrição com mais de 255 caracteres e clico em "Adicionar"
 Então devo ver a mensagem "Quantidade excedida de caracteres"
