describe('Teste completo', () => {
  const descricao = 'Tarefa completa'
  const lore = 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.'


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
    

//Caminho triste

  it('Deve excluir a tarefa', () => {
      cy.contains('.tarefa',descricao)
      .find('button[name="remover"]')
      .click()
      cy.contains('Tarefa excluída com sucesso').should('be.visible')
  })

  it('Cria outra tarefa', () => { 
    cy.get('#campo_nova_tarefa').type(lore)
    cy.get('#submit_nova_tarefa').click()
    cy.contains('Quantidade excedida de caracteres').should('be.visible')
  })


  
})