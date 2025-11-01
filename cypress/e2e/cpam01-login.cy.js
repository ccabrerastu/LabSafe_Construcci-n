
describe('CPAM01: Pruebas de Iniciar Sesión', () => {

  it('Flujo Normal: Debe permitir iniciar sesión a un administrador', () => {
    
    // 1. Visitar la página de login de tu aplicación.
    cy.visit('http://localhost:8080/'); 

    // 2. Ingresar credenciales del Administrador.
    cy.get('#codigo_institucional').type('718187');
    cy.get('#clave').type('12345678');
    

    // 3. Hacer clic en el botón de ingresar.
    cy.get('#btn-ingresar').click();

    // 4. ASERCIÓN (Verificación): El script comprueba que el resultado sea el esperado.
    cy.contains('Se envió un código de verificación a tu correo').should('be.visible');

  });

  it('Flujo Normal: Debe permitir iniciar sesión a un usuario estándar', () => {
    // 1. Visitar la página de login.
    cy.visit('http://localhost:8080/');

    // 2. Ingresar credenciales del Usuario Estándar.
    cy.get('#codigo_institucional').type('900900');
    cy.get('#clave').type('12345678');
    cy.get('#btn-ingresar').click();

    
    cy.contains('Bienvenido a LABSAFE Hola, estas son tus clases que haz sido registradas para la semana:').should('be.visible');
  });

});
