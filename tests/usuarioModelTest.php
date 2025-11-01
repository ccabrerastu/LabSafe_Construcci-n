<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../model/usuarioModel.php';


class usuarioModelTest extends TestCase {

    private $usuarioModel;

    protected function setUp(): void {
        $this->usuarioModel = new UsuarioModel();
    }

    public function testSettersAndGetters() {
        $this->usuarioModel->setNombre('Juan');
        $this->assertEquals('Juan', $this->usuarioModel->getNombre());

        $this->usuarioModel->setApellidos('Perez');
        $this->assertEquals('Perez', $this->usuarioModel->getApellidos());

        $this->usuarioModel->setCodigoInstitucional('20201234');
        $this->assertEquals('20201234', $this->usuarioModel->getCodigoInstitucional());

        $this->usuarioModel->setEmail('juan@example.com');
        $this->assertEquals('juan@example.com', $this->usuarioModel->getEmail());

        $this->usuarioModel->setContrasena('secreto');
        $this->assertEquals('secreto', $this->usuarioModel->getContrasena());

        $this->usuarioModel->setRol(1);
        $this->assertEquals(1, $this->usuarioModel->getRol());
    }

    public function testAgregarUsuarioReturnsBoolean() {
        
        $this->usuarioModel->setNombre('Test');
        $this->usuarioModel->setApellidos('User');
        $this->usuarioModel->setCodigoInstitucional('20200011');
        $this->usuarioModel->setEmail('testuser12@example.com');
        $this->usuarioModel->setContrasena('1234');
        $this->usuarioModel->setRol(2);

        $result = $this->usuarioModel->agregarUsuario();
        $this->assertIsBool($result);
    }

    public function testFindByCodigoInstitucional() {
        $usuario = $this->usuarioModel->findByCodigoInstitucional('20200001');
        if ($usuario !== null) {
            $this->assertArrayHasKey('idusuario', $usuario);
        } else {
            $this->assertNull($usuario);
        }
    }

    public function testCambiarRolReturnsBoolean() {
        $result = $this->usuarioModel->cambiarRol(1, 2);
        $this->assertIsBool($result);
    }
    public function testGuardarCodigoVerificacionReturnsBoolean() {
    $codigoInstitucional = '20200001'; 
    $codigoVerificacion = 'ABC123';

    $result = $this->usuarioModel->guardarCodigoVerificacion($codigoInstitucional, $codigoVerificacion);
    $this->assertIsBool($result);
    $this->assertTrue($result, "No se pudo guardar el código de verificación");
}

public function testVerificarCodigoReturnsArrayOrNull() {
    $codigoInstitucional = '20200001'; 
    $codigoVerificacion = 'ABC123';    

    $usuario = $this->usuarioModel->verificarCodigo($codigoInstitucional, $codigoVerificacion);

    if ($usuario !== null) {
        $this->assertIsArray($usuario);
        $this->assertArrayHasKey('codigo_institucional', $usuario);
        $this->assertEquals($codigoInstitucional, $usuario['codigo_institucional']);
        $this->assertEquals($codigoVerificacion, $usuario['codigo_verificacion']);
    } else {
        $this->assertNull($usuario);
    }
}
public function testVerificarCredencialesConDatosCorrectos() {
    $usuario = $this->usuarioModel->verificarCredenciales('20200001', '1234');
    $this->assertIsArray($usuario);
    $this->assertEquals('20200001', $usuario['codigo_institucional']);
}

public function testVerificarCredencialesConDatosIncorrectos() {
    $usuario = $this->usuarioModel->verificarCredenciales('20200001', '12345');
    $this->assertNull($usuario);
}
}
