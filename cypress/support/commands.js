/**
 * Comando personalizado para iniciar sesión con cualquier usuario.
 * Acepta username y password como argumentos.
 */
Cypress.Commands.add('login', (username, password) => {
  cy.session([username, password], () => {
    cy.visit('http://localhost:8080/');

    cy.get('#codigo_institucional').type(username);
    cy.get('#clave').type(password);
    cy.contains('button', 'Ingresar').click();

    cy.get('body').then(($body) => {
      if ($body.find('p:contains("Se envió un código de verificación")').length > 0) {
        
        cy.request(`http://localhost:8080/core/get_verification_code.php?userId=${username}`)
          .its('body')
          .then((verificationCode) => {
            expect(verificationCode).to.not.be.empty;
            cy.get('#codigo_verificacion').type(verificationCode);
            cy.contains('button', 'Validar Código').click();
          });
      }
    });

    cy.contains('Bienvenido a LABSAFE').should('be.visible');
  });
});
