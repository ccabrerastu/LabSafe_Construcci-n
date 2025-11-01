<?php
require_once __DIR__ . '/ReactivoModel.php';
require_once __DIR__ . '/MaterialModel.php';
require_once __DIR__ . '/ClaseModel.php';

class ReporteModel {

    public function generarReporteFiscalizados($fechaInicio, $fechaFin) {
        $claseModel = new ClaseModel();
        $solicitudes = $claseModel->obtenerSolicitudes();

        $datosFiltrados = [];
        foreach ($solicitudes as $s) {
            $fechaUso = strtotime($s['fecha_uso']);
            if ($s['es_fiscalizado'] == 1 && $s['estado'] === 'Aceptada' &&
                $fechaUso >= strtotime($fechaInicio) && $fechaUso <= strtotime($fechaFin)) {
                
                $datosFiltrados[] = [
                    $s['nombre_reactivo'],
                    $s['nombre_usuario'],
                    date('d/m/Y', $fechaUso),
                    $s['cantidad_solicitada'],
                    $s['nombre_curso']
                ];
            }
        }

        return [
            'titulo' => 'Uso de Reactivos Fiscalizados (' . date('d/m/Y', strtotime($fechaInicio)) . ' - ' . date('d/m/Y', strtotime($fechaFin)) . ')',
            'columnas' => ['Nombre Reactivo', 'Responsable', 'Fecha de Uso', 'Cantidad Usada', 'Curso'],
            'datos' => $datosFiltrados,
        ];
    }

    public function generarReporteInventarioMateriales() {
        $materialModel = new MaterialModel();
        $materiales = $materialModel->getAllMaterialesList();

        $datosFormateados = [];
        foreach ($materiales as $m) {
            $datosFormateados[] = [
                $m['nombre'],
                $m['tipo'],
                $m['cantidad_stock'],
                $m['descripcion']
            ];
        }

        return [
            'titulo' => 'Inventario Actual de Materiales',
            'columnas' => ['Nombre Material', 'Tipo', 'Stock Actual', 'Descripción'],
            'datos' => $datosFormateados,
        ];
    }

    public function generarReporteProximosAVencer() {
        $reactivoModel = new ReactivoModel();
        $reactivos = $reactivoModel->obtenerReactivos();

        $datosFiltrados = [];
        $hoy = time();
        $limiteDias = 30;

        foreach ($reactivos as $r) {
            if (!empty($r['fecha_vencimiento'])) {
                $fechaVencimiento = strtotime($r['fecha_vencimiento']);
                $diferenciaDias = ($fechaVencimiento - $hoy) / (60 * 60 * 24);

                if ($diferenciaDias >= 0 && $diferenciaDias <= $limiteDias) {
                    $datosFiltrados[] = [
                        $r['nombre'],
                        date('d/m/Y', $fechaVencimiento),
                        $r['cantidad'] . ' ' . ($r['nombre_unidad'] ?? ''),
                        $r['nombre_laboratorio'] ?? 'No asignado'
                    ];
                }
            }
        }
        
        usort($datosFiltrados, function($a, $b) {
            return strtotime(str_replace('/', '-', $a[1])) - strtotime(str_replace('/', '-', $b[1]));
        });

        return [
            'titulo' => 'Reactivos Próximos a Vencer (en 30 días o menos)',
            'columnas' => ['Nombre Reactivo', 'Fecha de Vencimiento', 'Cantidad Restante', 'Laboratorio'],
            'datos' => $datosFiltrados,
        ];
    }
    
    // --- NUEVO MÉTODO PARA REPORTE DE ENTRADA DE REACTIVOS ---
    public function generarReporteEntradaReactivos($fechaInicio, $fechaFin) {
        $reactivoModel = new ReactivoModel();
        $reactivos = $reactivoModel->obtenerReactivos();

        $datosFiltrados = [];
        foreach ($reactivos as $r) {
            if (!empty($r['fecha_recepcion'])) {
                $fechaIngreso = strtotime($r['fecha_recepcion']);
                $start = strtotime($fechaInicio);
                $end = strtotime($fechaFin . ' 23:59:59'); // Incluir todo el día de fin

                if ($fechaIngreso >= $start && $fechaIngreso <= $end) {
                    $datosFiltrados[] = [
                        $r['nombre'],
                        'N/A', // Cantidad Anterior no se almacena
                        $r['cantidad'] . ' ' . ($r['nombre_unidad'] ?? ''),
                        date('d/m/Y', $fechaIngreso)
                    ];
                }
            }
        }
        
        // Ordenar por fecha de ingreso, del más reciente al más antiguo
        usort($datosFiltrados, function($a, $b) {
            return strtotime(str_replace('/', '-', $b[3])) - strtotime(str_replace('/', '-', $a[3]));
        });

        return [
            'titulo' => 'Reporte de Entrada de Reactivos (' . date('d/m/Y', strtotime($fechaInicio)) . ' - ' . date('d/m/Y', strtotime($fechaFin)) . ')',
            'columnas' => ['Nombre Reactivo', 'Cantidad Anterior', 'Cantidad Ingresada', 'Fecha de Ingreso'],
            'datos' => $datosFiltrados,
        ];
    }
}
?>
