<?php
require_once __DIR__ . '/../model/ReporteModel.php';
require_once __DIR__ . '/../lib/fpdf.php'; 

class ReporteControlador {
    
    private $reporteModel;

    public function __construct() {
        $this->reporteModel = new ReporteModel();
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $nombreUsuario = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Admin';
        
        // --- INICIO MODIFICACIÓN 1: Añadir nuevo reporte por defecto ---
        $tipoSeleccionado = $_POST['tipo_reporte'] ?? 'entrada_reactivos_semanal'; 
        // --- FIN MODIFICACIÓN 1 ---

        $fechaInicioSeleccionada = $_POST['fecha_inicio'] ?? date('Y-m-d', strtotime('monday this week')); // Lunes de esta semana
        $fechaFinSeleccionada = $_POST['fecha_fin'] ?? date('Y-m-d', strtotime('sunday this week')); // Domingo de esta semana

        $reporteActual = null;
        
        // --- INICIO MODIFICACIÓN 2: Añadir case para el nuevo reporte ---
        switch ($tipoSeleccionado) {
            case 'reactivos_fiscalizados_mes':
                $reporteActual = $this->reporteModel->generarReporteFiscalizados($fechaInicioSeleccionada, $fechaFinSeleccionada);
                break;
            case 'inventario_materiales':
                $reporteActual = $this->reporteModel->generarReporteInventarioMateriales();
                break;
            case 'reactivos_proximos_vencer':
                $reporteActual = $this->reporteModel->generarReporteProximosAVencer();
                break;
            case 'entrada_reactivos_semanal': // <-- NUEVO CASE
                $reporteActual = $this->reporteModel->generarReporteEntradaReactivos($fechaInicioSeleccionada, $fechaFinSeleccionada);
                break;
            default:
                $reporteActual = $this->reporteModel->generarReporteEntradaReactivos($fechaInicioSeleccionada, $fechaFinSeleccionada);
                break;
        }
        // --- FIN MODIFICACIÓN 2 ---

        $baseUrl = "/"; 
        
        // --- INICIO MODIFICACIÓN 3: Añadir nuevo tipo de reporte a la lista ---
        $tiposDeReporte = [
            'entrada_reactivos_semanal' => 'Entrada de Reactivos (Semanal)', // <-- NUEVA OPCIÓN
            'reactivos_fiscalizados_mes' => 'Uso Reactivos Fiscalizados (Mes)',
            'inventario_materiales' => 'Inventario Actual Materiales',
            'reactivos_proximos_vencer' => 'Reactivos Próximos a Vencer',
        ];
        // --- FIN MODIFICACIÓN 3 ---

        require __DIR__ . '/../views/reportesVista.php';
    }

    public function descargarCSV() {
        $tipoSeleccionado = $_GET['tipo'] ?? 'entrada_reactivos_semanal';
        $fechaInicioSeleccionada = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fechaFinSeleccionada = $_GET['fecha_fin'] ?? date('Y-m-t');
        $reporteDatos = null;
        switch ($tipoSeleccionado) {
            case 'reactivos_fiscalizados_mes': $reporteDatos = $this->reporteModel->generarReporteFiscalizados($fechaInicioSeleccionada, $fechaFinSeleccionada); break;
            case 'inventario_materiales': $reporteDatos = $this->reporteModel->generarReporteInventarioMateriales(); break;
            case 'reactivos_proximos_vencer': $reporteDatos = $this->reporteModel->generarReporteProximosAVencer(); break;
            case 'entrada_reactivos_semanal': $reporteDatos = $this->reporteModel->generarReporteEntradaReactivos($fechaInicioSeleccionada, $fechaFinSeleccionada); break; // <-- NUEVO CASE
            default: die("Tipo de reporte no válido.");
        }
        $nombreArchivo = "Reporte_{$tipoSeleccionado}_" . date('Y-m-d') . ".csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        $output = fopen('php://output', 'w');
        fputcsv($output, $reporteDatos['columnas']);
        if (!empty($reporteDatos['datos'])) {
            foreach ($reporteDatos['datos'] as $fila) { fputcsv($output, $fila); }
        }
        fclose($output);
        exit();
    }
    
    public function descargarPDF() {
        $tipoSeleccionado = $_GET['tipo'] ?? 'entrada_reactivos_semanal';
        $fechaInicioSeleccionada = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fechaFinSeleccionada = $_GET['fecha_fin'] ?? date('Y-m-t');
        $reporteDatos = null;
        switch ($tipoSeleccionado) {
            case 'reactivos_fiscalizados_mes':
                $reporteDatos = $this->reporteModel->generarReporteFiscalizados($fechaInicioSeleccionada, $fechaFinSeleccionada);
                break;
            case 'inventario_materiales':
                $reporteDatos = $this->reporteModel->generarReporteInventarioMateriales();
                break;
            case 'reactivos_proximos_vencer':
                $reporteDatos = $this->reporteModel->generarReporteProximosAVencer();
                break;
            case 'entrada_reactivos_semanal': // <-- NUEVO CASE
                $reporteDatos = $this->reporteModel->generarReporteEntradaReactivos($fechaInicioSeleccionada, $fechaFinSeleccionada);
                break;
            default:
                die("Tipo de reporte no válido.");
        }

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $titulo = mb_convert_encoding($reporteDatos['titulo'], 'ISO-8859-1', 'UTF-8');
        $pdf->Cell(0, 10, $titulo, 0, 1, 'C');
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);
        $columnas = $reporteDatos['columnas'];
        $numColumnas = count($columnas);
        $anchoPagina = 277; 
        $anchoColumna = $anchoPagina / ($numColumnas > 0 ? $numColumnas : 1);
        foreach ($columnas as $header) {
            $header_convertido = mb_convert_encoding($header, 'ISO-8859-1', 'UTF-8');
            $pdf->Cell($anchoColumna, 7, $header_convertido, 1, 0, 'C', true);
        }
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 9);
        if (!empty($reporteDatos['datos'])) {
            foreach ($reporteDatos['datos'] as $fila) {
                foreach ($fila as $celda) {
                    $celda_convertida = mb_convert_encoding($celda ?? '', 'ISO-8859-1', 'UTF-8');
                    $pdf->Cell($anchoColumna, 6, $celda_convertida, 1);
                }
                $pdf->Ln();
            }
        } else {
            $pdf->Cell(0, 10, 'No hay datos para mostrar.', 1, 1, 'C');
        }
        $nombreArchivo = "Reporte_{$tipoSeleccionado}_" . date('Y-m-d') . ".pdf";
        $pdf->Output('D', $nombreArchivo);
        exit();
    }
}
?>
