<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../model/ClaseModel.php';

class ClaseModelTest extends TestCase {
    private $model;

    protected function setUp(): void {
        $this->model = new ClaseModel();
    }

    public function testGetAllMaterialesListReturnsArray() {
        $materiales = $this->model->getAllMaterialesList();
        $this->assertIsArray($materiales);
        if (count($materiales) > 0) {
            $this->assertArrayHasKey('id_material', $materiales[0]);
            $this->assertArrayHasKey('nombre', $materiales[0]);
            $this->assertArrayHasKey('tipo', $materiales[0]);
        }
    }

    public function testRegistrarClaseReturnsInsertedId() {
        $id_usuario = '2';
        $fecha_clase = '2025-07-01';
        $hora_inicio = '10:00:00';
        $hora_fin = '12:00:00';
        $id_laboratorio = 1;
        $id_curso = 1;
        $justificacion = 'Clase de prueba';

        $idClase = $this->model->registrarClase($id_usuario, $fecha_clase, $hora_inicio, $hora_fin, $id_laboratorio, $id_curso, $justificacion);

        $this->assertIsInt($idClase);
        $this->assertGreaterThan(0, $idClase);
    }

    public function testRegistrarMaterialesClaseDoesNotReturn() {
        
        $idClase = 1;
        $materiales = [1 => 2.5, 2 => 0, 3 => 1]; 

        $this->model->registrarMaterialesClase($idClase, $materiales);
        $this->assertTrue(true); 
    }

    public function testEsFiscalizadoReturnsBoolean() {
        
        $idReactivo = 1;
        $resultado = $this->model->esFiscalizado($idReactivo);
        $this->assertIsBool($resultado);
    }

    public function testObtenerNombreReactivoReturnsString() {
        $idReactivo = 1;
        $nombre = $this->model->obtenerNombreReactivo($idReactivo);
        $this->assertIsString($nombre);
        $this->assertNotEmpty($nombre);
    }

    public function testObtenerClasesPorUsuarioReturnsArray() {
        $idUsuario = '123456';
        $clases = $this->model->obtenerClasesPorUsuario($idUsuario);
        $this->assertIsArray($clases);
    }

    public function testActualizarEstadoSolicitud2ReturnsBoolean() {
      
        $idSolicitud = 1;
        $idUsuario = 1;
        $estado = 'Aprobado';
        $nota = 'Todo correcto';

        $resultado = $this->model->actualizarEstadoSolicitud2($idSolicitud, $idUsuario, $estado, $nota);
        $this->assertIsBool($resultado);
    }
}
