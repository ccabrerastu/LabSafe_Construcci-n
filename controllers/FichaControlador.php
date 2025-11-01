<?php 
require_once 'model/FichaModel.php';
require_once 'model/ClaseModel.php'; // Asegúrate de incluir ClaseModel si lo necesitas para otras funciones
require_once __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class FichaControlador {
    private $fichaModel;
    private $claseModel; // Agregado para usar en la obtención de datos de clase

    public function __construct() {
        $this->fichaModel = new FichaModel();
        $this->claseModel = new ClaseModel(); // Inicializar ClaseModel
    }
        /**
         * Caso de Uso 010 - Generar fichas de práctica
         * Autor: Camila
         * Este metodo permite generar la ficha de practica según la clase registrada
         * 
         */
    public function generarFicha() {

        session_start();
        $idUsuario = $_SESSION['idusuario'] ?? null;
        
        // Se puede pasar un ID de clase si se quiere precargar una ficha
        $idClaseSeleccionada = isset($_POST['id_clase']) && is_numeric($_POST['id_clase']) ? $_POST['id_clase'] : null;

        $clasesUsuario = $this->fichaModel->obtenerClasesDelUsuario($idUsuario);

        $nombreDocente = $_SESSION['nombre_docente'] ?? '';
        $apellidoDocente = $_SESSION['apellido_docente'] ?? '';
        
        require 'views/generarFichaVista.php';
    }

    /**
     * Maneja la solicitud AJAX para obtener datos de la ficha o de la clase.
     * Responde con un JSON que contiene los datos.
     */
    public function obtenerDatosClaseAjax() {
        // Limpia cualquier salida previa para asegurar que la respuesta sea solo JSON
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json');

        $idClase = $_GET['id_clase'] ?? null;
        if (!$idClase) {
            echo json_encode(['error' => 'ID de clase no recibido']);
            exit;
        }

        // 1. Intentar obtener una ficha de práctica ya guardada para esta clase
        $fichaExistente = $this->fichaModel->obtenerFichaPracticaPorIdClase($idClase);

        $response = [];

        if ($fichaExistente) {
            // Si se encuentra una ficha, devolver todos sus datos
            $response = [
                'tipo'          => 'ficha_existente',
                'id_ficha'      => $fichaExistente['id_ficha'],
                'titulo'        => $fichaExistente['titulo'],
                'objetivo'      => $fichaExistente['objetivo'],
                'procedimiento' => $fichaExistente['procedimiento'], // Ahora ya es un array
                'preguntas'     => $fichaExistente['preguntas'], // Ya es un array
                'materiales'    => $fichaExistente['materiales'], // Ya es un array
                'reactivos'     => $fichaExistente['reactivos']   // Ya es un array
            ];
        } else {
            // Si no hay ficha guardada, obtener materiales y reactivos directamente de la clase
            $materialesClase = $this->fichaModel->obtenerMaterialesClase($idClase);
            $reactivosClase = $this->fichaModel->obtenerReactivosClase($idClase);

            $response = [
                'tipo'          => 'clase_nueva',
                'titulo'        => '', // Vacío para una nueva ficha
                'objetivo'      => '', // Vacío para una nueva ficha
                'procedimiento' => [], // Array vacío para una nueva ficha
                'preguntas'     => [], // Array vacío para una nueva ficha
                'materiales'    => $materialesClase, // Array de materiales de la clase
                'reactivos'     => $reactivosClase    // Array de reactivos de la clase
            ];
        }

        echo json_encode($response);
        exit;
    }

    /**
     * Guarda o actualiza una ficha de práctica.
     */
    public function guardarOActualizarFicha() {
        session_start();
        header('Content-Type: application/json'); // Responder siempre con JSON

        $idUsuario = $_SESSION['idusuario'] ?? null;
        if (!$idUsuario) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Usuario no autenticado.']);
            exit;
        }

        $idFicha = $_POST['id_ficha'] ?? null; // ID de la ficha si existe
        $idClase = $_POST['id_clase'] ?? null;
        $titulo = trim($_POST['titulo_clase'] ?? '');
        $objetivo = trim($_POST['objetivo'] ?? '');
        
        // Ahora, procedimiento_pasos y pregunta_reporte vienen como JSON strings
        $procedimientoJson = $_POST['procedimiento_pasos'] ?? '[]';
        $procedimiento = json_decode($procedimientoJson, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("Error al decodificar procedimiento: " . json_last_error_msg());
            $procedimiento = []; // Array vacío si hay error
        }

        if (!is_array($procedimiento)) {
            $procedimiento = [];
        }
        
        // Forzar array no vacío
        if (empty($procedimiento)) {
            $procedimiento = [""];
        }

        // Añade esto para depuración
        error_log("Procedimiento JSON recibido: " . $procedimientoJson);
        error_log("Procedimiento decodificado: " . print_r($procedimiento, true));
            
        $procedimiento = json_decode($procedimientoJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("FichaControlador: Error JSON al decodificar procedimiento: " . json_last_error_msg());
            error_log("Contenido recibido: " . $procedimientoJson);
            $procedimiento = []; 
        }
        
        // Añade esto para ver el array decodificado
        error_log("Procedimiento decodificado: " . print_r($procedimiento, true));
        
        // ... (resto del código existente)
        $preguntasJson = $_POST['pregunta_reporte'] ?? '[]';

        // Decodificar el JSON de procedimiento y preguntas
        $procedimiento = json_decode($procedimientoJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("FichaControlador: Error JSON al decodificar procedimiento: " . json_last_error_msg());
            $procedimiento = []; 
        }

        $preguntas = json_decode($preguntasJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("FichaControlador: Error JSON al decodificar preguntas: " . json_last_error_msg());
            $preguntas = []; 
        }
       

        // Decodificar los datos JSON de materiales y reactivos
        $materialesData = $_POST['materiales_usar_data'] ?? '[]';
        $reactivosData = $_POST['reactivos_usar_data'] ?? '[]'; 

        $materiales = json_decode($materialesData, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("FichaControlador: Error JSON al decodificar materiales: " . json_last_error_msg());
            $materiales = []; 
        }

        $reactivos = json_decode($reactivosData, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("FichaControlador: Error JSON al decodificar reactivos: " . json_last_error_msg());
            $reactivos = []; 
        }

        if (!$idClase || empty($titulo) || empty($objetivo)) {
             http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios (Clase, Título, Objetivo).']);
            exit;
        }
        
        // Obtener la fecha actual para la ficha
        $fechaActual = date('Y-m-d'); 

        $resultado = false;
        if ($idFicha) {
            // Actualizar ficha existente
            $resultado = $this->fichaModel->actualizarFichaPractica(
                (int)$idFicha, 
                (int)$idUsuario, 
                $fechaActual, 
                (int)$idClase, 
                $titulo, 
                $objetivo, 
                $procedimiento, // Ahora es un array
                $preguntas, 
                $materiales, 
                $reactivos
            );
        } else {
            // Guardar nueva ficha
            $resultado = $this->fichaModel->guardarFichaPractica(
                (int)$idUsuario, 
                $fechaActual, 
                (int)$idClase, 
                $titulo, 
                $objetivo, 
                $procedimiento, // Ahora es un array
                $preguntas, 
                $materiales, 
                $reactivos
            );
        }

        if ($resultado) {
            echo json_encode(['success' => true, 'message' => 'Ficha guardada/actualizada exitosamente.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar/actualizar la ficha. Por favor, revise los logs del servidor para más detalles.']);
        }
        exit;
    }
    
public function generarPdf() 
{
    session_start();

    $idFicha = $_GET['id_ficha'] ?? null;

    if (!$idFicha) {
        die("❌ Error: ID de ficha no proporcionado.");
    }

    $ficha = $this->fichaModel->obtenerFichaPracticaPorIdFicha($idFicha);
    if (!$ficha) {
        die("❌ Error: Ficha no encontrada.");
    }

    $datosClase = $this->fichaModel->obtenerDatosClase($ficha['id_clase']);

    $nombreDocente = $_SESSION['nombre_docente'] ?? '';
    $apellidoDocente = $_SESSION['apellido_docente'] ?? '';
    $nombreCompletoDocente = trim($nombreDocente . ' ' . $apellidoDocente);

    $data = [
        'ficha' => $ficha,
        'datosClase' => $datosClase,
        'nombreCompletoDocente' => $nombreCompletoDocente,
        'fechaActual' => date('d/m/Y')
    ];

    // DEBUG 1: Verificar datos antes de generar PDF
    // die("📌 Datos listos para generar PDF: " . json_encode($data));

    $html = $this->renderPdfTemplate($data);

    // Configurar Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $pdfOutput = $dompdf->output();

    // DEBUG 2: Confirmar que Dompdf generó algo
    if (empty($pdfOutput)) {
        die("❌ Dompdf no generó salida");
    }
    // die("✅ Dompdf generó PDF correctamente");

    // Carpeta destino
    $folderPath = "assets/docs/fichasdepractica/";
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    // Limpiar datos para nombre de archivo
    $nombreCurso = preg_replace('/[^A-Za-z0-9_\-]/', '_', $datosClase['nombre_curso'] ?? 'curso');
    $fechaClase = date('Y-m-d', strtotime($datosClase['fecha_clase'] ?? ''));
    $nombreDocenteLimpio = preg_replace('/[^A-Za-z0-9_\-]/', '_', $nombreCompletoDocente);

    // Nombre de archivo con más contexto
    $pdfFileName = "Ficha_{$nombreDocenteLimpio}_{$fechaClase}_{$nombreCurso}.pdf";
    $fullPath = $folderPath . $pdfFileName;

    // Guardar archivo en disco
    $result = file_put_contents($fullPath, $pdfOutput);

    // Ruta relativa para guardar en base de datos
    $rutaRelativa = "assets/docs/fichasdepractica/" . $pdfFileName;

    // Guardar la ruta del PDF en la BD
    $this->fichaModel->guardarRutaPdf($ficha['id_ficha'], $rutaRelativa);

    // Mostrar PDF en navegador
    header("Content-Type: application/pdf");
    header("Content-Disposition: inline; filename=\"$pdfFileName\"");
    echo $pdfOutput;
    exit;
}















    /**
     * Helper para renderizar la plantilla HTML del PDF.
     * En un proyecto real, esto sería un archivo de vista independiente.
     */

    private function renderPdfTemplate($data) {

        // Extraer los datos para que sean directamente accesibles en la plantilla
        extract($data); 
         $logoPath = __DIR__ . '/../assets/imagenes/upt.png'; // La ruta corregida

        // *** ASEGÚRATE DE QUE ESTA LÍNEA ESTÉ AQUÍ ***
        error_log("Dompdf intentando cargar imagen desde: " . $logoPath); 

        ob_start(); 


        ob_start(); // Iniciar buffer de salida para capturar el HTML
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Ficha de Práctica</title>
            <style>
                 body { font-family: sans-serif; margin: 20px; font-size: 10pt; }
                h1, h2 { color: #333; }
                h1 { font-size: 18pt; text-align: center; margin-bottom: 20px; }
                h2 { font-size: 14pt; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 20px; }
                .section { margin-bottom: 15px; }
                .section p { margin-bottom: 5px; }
                .label { font-weight: bold; }
                ul { list-style: none; padding: 0; margin: 0;}
                ul li { margin-bottom: 5px; }
                ol { padding-left: 20px; }
                ol li { margin-bottom: 5px; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                
                /* Estilos para el encabezado con logo y datos */
                .header-container {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start; /* Alinea los elementos en la parte superior */
                    margin-bottom: 20px;
                }
                .logo-left {
                    flex-shrink: 0; /* Evita que el logo se encoja */
                    width: 100px; /* Ajusta el tamaño según sea necesario */
                    height: auto;
                    float: left; /* Flota el logo a la izquierda */
                    margin-right: 20px; /* Espacio a la derecha del logo */
                }
                .header-info { 
                    flex-grow: 1; /* Permite que la información ocupe el espacio restante */
                    text-align: right; 
                    font-size: 9pt; 
                    float: right; /* Flota la información a la derecha */
                }
                .header-info span { display: block; }
                .clearfix::after {
                    content: "";
                    clear: both;
                    display: table;
                    
                }
            </style>
        </head>
        <body>
            <div class="header-container clearfix">
                <div class="header-info">
                    <span><span class="label">Docente:</span> <?= htmlspecialchars($nombreCompletoDocente) ?></span>
                    <span><span class="label">Fecha de Generación:</span> <?= htmlspecialchars($fechaActual) ?></span>
                </div>
            </div>

            <h1>Fichas de Práctica</h1>

            <div class="section">
                <h2>Información General</h2>
                <p><span class="label">Título de la Práctica:</span> <?= htmlspecialchars($ficha['titulo'] ?? 'N/A') ?></p>
                <p><span class="label">Clase Asociada:</span> <?= htmlspecialchars($datosClase['nombre_curso'] ?? 'N/A') ?></p>
                <p><span class="label">Fecha de la Clase:</span> <?= htmlspecialchars($datosClase['fecha_clase'] ?? 'N/A') ?></p>
                <p><span class="label">Objetivo:</span></p>
                <p><?= nl2br(htmlspecialchars($ficha['objetivo'] ?? 'N/A')) ?></p>
            </div>

            <div class="section">
                <h2>Materiales a Utilizar</h2>
                <?php if (!empty($ficha['materiales'])): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Material</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ficha['materiales'] as $material): ?>
                                <tr>
                                    <td><?= htmlspecialchars($material['nombre'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($material['cantidad'] ?? 'N/A') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No se especificaron materiales.</p>
                <?php endif; ?>
            </div>

            <div class="section">
                <h2>Reactivos a Utilizar</h2>
                <?php if (!empty($ficha['reactivos'])): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Reactivo</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ficha['reactivos'] as $reactivo): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reactivo['nombre'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($reactivo['cantidad'] ?? 'N/A') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No se especificaron reactivos.</p>
                <?php endif; ?>
            </div>

            <div class="section">
                <h2>Procedimiento</h2>
                <?php if (!empty($ficha['procedimiento'])): ?>
                    <ol>
                        <?php foreach ($ficha['procedimiento'] as $index => $paso): ?>
                            <li><?= nl2br(htmlspecialchars($paso)) ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <p>No se especificó un procedimiento.</p>
                <?php endif; ?>
            </div>

            <div class="section">
                <h2>Cuestionario de Reporte</h2>
                <?php if (!empty($ficha['preguntas'])): ?>
                    <ul>
                        <?php foreach ($ficha['preguntas'] as $index => $pregunta): ?>
                            <li><span class="label">Pregunta <?= $index + 1 ?>:</span> <?= nl2br(htmlspecialchars($pregunta)) ?></li>
                            <li style="margin-top: 10px; margin-bottom: 20px;">___________________________________________________________________________________________</li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No se especificaron preguntas para el reporte.</p>
                <?php endif; ?>
            </div>

        </body>
        </html>
        <?php
        return ob_get_clean(); // Devolver el contenido del buffer
    }

}