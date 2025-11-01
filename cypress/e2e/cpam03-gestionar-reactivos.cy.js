describe('CPAM03: Pruebas de Gestión de Reactivos', () => {

  beforeEach(() => {
    cy.login('212324', '12345678'); 
    cy.visit('http://localhost:8080/index.php?c=Dashboard&a=index');
  });

  it('Flujo Normal: Debe permitir agregar un nuevo reactivo', () => {
    cy.get('#hamburger-btn').should('be.visible').click();

    cy.contains('a', 'Gestionar Reactivo').click({ force: true });
    
    cy.contains('a', 'Agregar Reactivo').click();

    cy.url().should('include', 'c=Reactivo&a=create');
    cy.contains('h1', 'Agregar Reactivo').should('be.visible');
    
    cy.get('#nombre_reactivo').type('Acido Nitrico');
    cy.get('#formula_quimica').type('H2SO4');
    cy.get('#concentracion_pureza').type('98');
    cy.get('#unidad_medida').select('1'); 
    cy.get('#numero_onu').type('1830');
    cy.get('#cantidad').type('500');
    cy.get('#fecha_caducidad').type('2026-12-31');
    cy.get('#fecha_recepcion').type('2025-01-01');
    cy.get('#tipo_reactivo').select('1');
    cy.get('#estado_reactivo').select('2');
    
    cy.get('#norma_nfpa_img').selectFile('cypress/fixtures/nfpa.jpg');
    
    cy.contains('button', 'Agregar Reactivo').click();

    cy.url().should('include', 'c=Reactivo&a=index');
    cy.contains('Acido Nitrico').should('be.visible');
  });


  it('Flujo Normal: Debe permitir editar un reactivo existente', () => {
    cy.get('#hamburger-btn').should('be.visible').click();

    cy.contains('a', 'Gestionar Reactivo').click({ force: true });
    
    cy.contains('a', 'Agregar Reactivo').click();

    cy.get('#nombre_reactivo').type('Acido Nitrico');
    cy.get('#formula_quimica').type('NaOH');
    cy.get('#concentracion_pureza').type('98');
    cy.get('#cantidad').type('100');
    cy.get('#fecha_caducidad').type('2025-08-01');
    cy.get('#fecha_recepcion').type('2025-02-01');
    cy.get('#unidad_medida').select('4'); 
    cy.get('#numero_onu').type('1830');
    cy.get('#tipo_reactivo').select('0'); 
    cy.get('#estado_reactivo').select('1');
    cy.get('#norma_nfpa_img').selectFile('cypress/fixtures/nfpa.jpg');
    
    cy.contains('button', 'Agregar Reactivo').click();
    
    cy.url().should('include', 'c=Reactivo&a=index');
    cy.contains('Acido Nitrico').should('be.visible');
    
    cy.contains('tr', 'Acido Nitrico')
      .find('a:contains("Editar")')
      .click();

    cy.get('#modalEditarReactivo', { timeout: 10000 }).should('be.visible');

    const nuevaCantidad = '250';
    const nuevaFecha = '2027-10-15';
    cy.get('#modal_cantidad').clear().type(nuevaCantidad);
    cy.get('#modal_fecha_vencimiento').clear().type(nuevaFecha);
    cy.get('#modalEditarReactivo').contains('button', 'Guardar').click();

    cy.contains('tr', 'Acido Nitrico').within(() => {
        cy.contains(nuevaCantidad).should('be.visible');
        cy.contains('15/10/2027').should('be.visible');
    });
  });

});
