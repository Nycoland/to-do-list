describe('Teste completo', () => {
  const descricao = 'Tarefa completa'

  beforeEach(() => {
    cy.visit('http://localhost:8000/')
  })

  it('Deve criar uma tarefa', () => {   // Cria a tarefa
  
    cy.get('#campo_nova_tarefa').type(descricao)
    cy.get('#submit_nova_tarefa').click()

    cy.contains('.tarefa span', descricao).should('be.visible')  // Verifica se apareceu

})

  it('Deve marcar a tarefa como concluida', () => {     // Clica no botão "Concluir" da tarefa recém-criada
      
    cy.contains('.tarefa', descricao)
      .find('button[name="toggle_concluida"]')
      .click()
    })

  it('Deve marcar a tarefa como reabrir', () => { // Verifica que mudou para "Reabrir"
      cy.contains('.tarefa', descricao)
      .find('button[name="toggle_concluida"]')
      .should('contain.text', 'Reabrir')
      .click()

      
      cy.contains('.tarefa', descricao)
      .find('button[name="toggle_concluida"]')
      .click()
  })
    

  it('Deve excluir a tarefa', () => {
      cy.contains('.tarefa',descricao)
      .find('button[name="remover"]')
      .click()
  })

  it('Cria outra tarefa', () => {
    cy.get('#campo_nova_tarefa').type(descricao)
    cy.get('#submit_nova_tarefa').click()
  })

  it('Deve excluir a tarefa', () => {
    cy.contains('.tarefa', descricao)
    .find('button[name="remover"]')
    .click()
  })

  
})