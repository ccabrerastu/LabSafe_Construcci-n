<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../model/ReactivoModel.php'; 

class ReactivoModelTest extends TestCase {
    private $model;

    protected function setUp(): void {
        
        $this->model = new ReactivoModel();
    }

    public function testCrearReactivo() {
        $nombre = 'Reactivo de prueba';
        $formula_quimica = 'CH3COOH';
        $concentracion = '99%';
        $idunidamedida = 1; 
        $numero_onu = '2789';
        $cantidad = 2;
        $fecha_vencimiento = '2026-12-31';
        $fecha_recepcion = '2025-06-01';
        $es_fiscalizado = 0;
        $id_estado = 1;
        $fichatecnica = 'ficha_prueba.pdf';
        $fichaseguridad = 'ficha_seguridad_prueba.pdf';
        $normanfpa = 'nfpa.jpg';

        $resultado = $this->model->crearReactivo(
            $nombre,
            $formula_quimica,
            $concentracion,
            $idunidamedida,
            $numero_onu,
            $cantidad,
            $fecha_vencimiento,
            $fecha_recepcion,
            $es_fiscalizado,
            $id_estado,
            $fichatecnica,
            $fichaseguridad,
            $normanfpa
        );

     
        $this->assertTrue($resultado !== false);
    }


    public function testObtenerReactivos() {
        $reactivos = $this->model->obtenerReactivos();

       
        $this->assertIsArray($reactivos);

        if (count($reactivos) > 0) {
            $reactivo = $reactivos[0];
            $this->assertArrayHasKey('nombre', $reactivo);
            $this->assertArrayHasKey('formula_quimica', $reactivo);
        }
    }


    public function testObtenerPorFiscalizado() {
        $reactivos = $this->model->obtenerPorFiscalizado(1); // Reactivos fiscalizados
        $this->assertIsArray($reactivos);
    }

    public function testObtenerReactivoPorId() {
        $reactivo = $this->model->obtenerReactivoPorId(1); // Asegúrate de que exista
        $this->assertIsArray($reactivo);
        $this->assertArrayHasKey('nombre', $reactivo);
    }

   

    public function testObtenerReactivosCriticos() {
        $resultado = $this->model->obtenerReactivosCriticos();
        $this->assertIsArray($resultado);
    }

    public function testBuscarFichaTecnica() {
        $resultado = $this->model->buscarFichaTecnica('Ácido clorhídrico');
        $this->assertIsString($resultado);
    }

    public function testBuscarFichaSeguridad() {
        $resultado = $this->model->buscarFichaSeguridad('Ácido clorhídrico');
        $this->assertIsString($resultado);
    }

    public function testActualizarFechaVencimiento() {
        $resultado = $this->model->actualizarFechaVencimiento(1, '2026-12-31');
        $this->assertTrue($resultado);
    }

    public function testActualizarCantidad() {
        $resultado = $this->model->actualizarCantidad(1, 123);
        $this->assertTrue($resultado);
    }
    

}
