describe('CU10: Pruebas de Registrar Clase en el Laboratorio', () => {

  beforeEach(() => {
    cy.login('900900', '12345678'); 

    cy.visit('http://localhost:8080/views/DashboardUVista.php');
  });

  it('Flujo Normal: Debe permitir a un docente registrar una clase', () => {
    // 1. Navegar a la sección de "Registrar Clase"
    cy.get('#hamburger-btn').should('be.visible').click();
    cy.contains('a', 'Registrar Clase').click({ force: true });

    // 2. **CORRECCIÓN:** Verificar que la URL sea la correcta.
    cy.url().should('include', 'c=Clase&a=registrarClase');
    cy.contains('h1', 'Agregar clase').should('be.visible');

    // 3. Llenar los datos de la clase con los IDs y valores correctos
    cy.get('#fecha_clase').type('2025-06-10');
    cy.get('#bloque_horario').select('10:00-12:00'); 
    cy.get('#laboratorio').select('2');
    cy.get('#curso').select('1');
    cy.get('#justificacion').type('Clase de recuperación.');

    // 4. Seleccionar reactivos y materiales
    cy.contains('tr', 'Acido Sulfurico')
      .find('input[type="number"]')
      .type('5');

    cy.contains('tr', 'Yoduro de potasio')
      .find('input[type="number"]')
      .type('1');
      
    cy.contains('tr', 'Espatula')
      .find('input[type="number"]')
      .type('5');

    // 5. Enviar el formulario
    cy.contains('button', 'Registrar Clase').click();

    // 6. ASERCIÓN FINAL: Verificar el mensaje de éxito.
    cy.contains('¡Éxito!').should('be.visible');
    cy.contains('Reactivos fiscalizados requieren aprobación').should('be.visible');
  });

});
