describe('CPAM02: Pruebas de Gestión de Usuario', () => {

  beforeEach(() => {
    cy.login('212324', '12345678');
    cy.visit('http://localhost:8080/index.php?c=Dashboard&a=index');
  });

  it('Flujo Normal: Debe permitir asignar el rol de Administrador a un docente', () => {
    cy.get('#hamburger-btn').should('be.visible').click();
    cy.contains('a', 'Gestionar Usuario').should('be.visible').click();

    cy.contains('tr', 'Maritza Catari Cutipa')
      .find('a:contains("Asignar Admin")')
      .click();

    cy.on('window:confirm', (str) => {
      expect(str).to.equal('¿Estás seguro de que quieres asignar el rol de Administrador a este usuario?');
    });

    cy.contains('Rol de administrador asignado correctamente').should('be.visible');
  });

  it('Flujo Normal: Debe permitir quitar el rol de Administrador a un usuario', () => {
    cy.get('#hamburger-btn').should('be.visible').click();
    cy.contains('a', 'Gestionar Usuario').should('be.visible').click();

    cy.contains('tr', 'Maritza Catari Cutipa')
      .find('a:contains("Quitar Admin")')
      .click();

    cy.on('window:confirm', (str) => {
      expect(str).to.equal('¿Estás seguro de que quieres quitar el rol de Administrador a este usuario?');
    });

    cy.contains('Rol de administrador quitado correctamente (asignado como Docente)').should('be.visible');
  });

});
