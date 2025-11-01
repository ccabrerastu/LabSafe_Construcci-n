describe('CU18: Pruebas de Gestión de Alertas de Reactivos', () => {

  beforeEach(() => {
    cy.login('212324', '12345678');
  });

  it('Flujo Normal: Debe permitir actualizar un reactivo próximo a vencer desde el dashboard', () => {
    cy.visit('http://localhost:8080/index.php?c=Reactivo&a=create');

    const uniqueReagentName = `Reactivo a Vencer ${Date.now()}`;
    const futureDate = new Date();
    futureDate.setDate(futureDate.getDate() + 10);
    const expirationDate = futureDate.toISOString().split('T')[0];

    cy.get('#nombre_reactivo').type(uniqueReagentName);
    cy.get('#formula_quimica').type('VENCER');
    cy.get('#concentracion_pureza').type('98');
    cy.get('#cantidad').type('50');
    cy.get('#fecha_caducidad').type(expirationDate);
    cy.get('#fecha_recepcion').type('2025-02-01');
    cy.get('#unidad_medida').select('4');
    cy.get('#numero_onu').type('1830');
    cy.get('#tipo_reactivo').select('0');
    cy.get('#estado_reactivo').select('1');
    cy.get('#norma_nfpa_img').selectFile('cypress/fixtures/nfpa.jpg');
    cy.contains('button', 'Agregar Reactivo').click();
    cy.url().should('include', 'c=Reactivo&a=index');
    
    cy.visit('http://localhost:8080/index.php?c=Dashboard&a=index');

    cy.contains('p', 'Reactivos próximos a vencer')
      .next('div')
      .find('table')
      .contains('tr', uniqueReagentName)
      .should('be.visible')
      .find('td:contains("Ver")')
      .click();

    cy.get('#modal', { timeout: 10000 }).should('be.visible');

    const newExpirationDate = '2099-12-31';
    cy.get('#modal #fecha').type(newExpirationDate);
    cy.get('#modal').contains('button', 'Guardar').click();

    cy.contains('p', 'Reactivos próximos a vencer')
      .next('div')
      .find('table')
      .contains('tr', uniqueReagentName)
      .should('not.exist');
  });
  

  it('Flujo Normal: Debe permitir actualizar un reactivo con bajo stock desde el dashboard', () => {
    cy.visit('http://localhost:8080/index.php?c=Reactivo&a=create');
    
    const uniqueReagentName = `Reactivo Bajo Stock ${Date.now()}`;
    const lowStockQuantity = 3;

    cy.get('#nombre_reactivo').type(uniqueReagentName);
    cy.get('#formula_quimica').type('STOCK');
    cy.get('#concentracion_pureza').type('98');
    cy.get('#cantidad').type(lowStockQuantity);
    cy.get('#fecha_caducidad').type('2099-01-01');
    cy.get('#fecha_recepcion').type('2025-01-01');
    cy.get('#unidad_medida').select('4');
    cy.get('#numero_onu').type('1830');
    cy.get('#tipo_reactivo').select('0');
    cy.get('#estado_reactivo').select('1');
    cy.get('#norma_nfpa_img').selectFile('cypress/fixtures/nfpa.jpg');
    cy.contains('button', 'Agregar Reactivo').click();
    cy.url().should('include', 'c=Reactivo&a=index');

    cy.visit('http://localhost:8080/index.php?c=Dashboard&a=index');


    cy.contains('p', 'Reactivos con bajo stock')
      .next('div')
      .find('table')
      .contains('tr', uniqueReagentName)
      .should('be.visible')
      .find('td:contains("Ver")')
      .click();

    cy.get('#modal', { timeout: 10000 }).should('be.visible');

    const newQuantity = 100;
    cy.get('#modal #cantidad').clear().type(newQuantity);
    cy.get('#modal').contains('button', 'Guardar').click();
    
    cy.contains('p', 'Reactivos con bajo stock')
      .next('div')
      .find('table')
      .contains('tr', uniqueReagentName)
      .should('not.exist');
  });

});
