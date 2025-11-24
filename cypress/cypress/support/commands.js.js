Cypress.commands.add('criarTarefa', (descricao) => {
  cy.get('#campo_nova_tarefa').type(descricao)
  cy.get('#submit_nova_tarefa').click()
  cy.contains('Tarefa adicionada com sucesso!').should('be.visible')
})