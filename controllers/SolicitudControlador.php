<?php
require_once 'vendor/autoload.php';
require_once 'model/usuarioModel.php';
require_once 'model/ReactivoModel.php';
require_once 'model/MaterialModel.php';
require_once 'model/ClaseModel.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SolicitudControlador {
   private $reactivoModel;
   private $materialModel;
   private $claseModel;


    public function __construct()
    {
        $this->reactivoModel = new ReactivoModel();
        $this->materialModel = new MaterialModel();
        $this->claseModel = new ClaseModel();

    }

    public function index() 
    {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $idUsuario = $_SESSION['idusuario'] ?? null;

    if (!$idUsuario) {
        header("Location:index.php?c=Clase&a=registrarClase");
        exit;
    }

    $solicitudes = $this->claseModel->obtenerSolicitudesPorUsuario($idUsuario);
    $conteoEstados = $this->claseModel->obtenerConteoSolicitudesPorEstado($idUsuario);
    
    require __DIR__ . '/../views/miSolicitudVista.php';
    }
      /**
     * Rq Funcional: Gestionar Solicitud
     * Autor: Ivan
     * Fecha: 08/08/25
     * Descripción: Este método permite consultar y agrupar solicitudes
     */

    public function index2() 
    {
    $solicitudesRaw = $this->claseModel->obtenerSolicitudes();
    $solicitudesPendientesAgrupadas = [];

    foreach ($solicitudesRaw as $solicitud) {
    $idClase = $solicitud['idclase'];

    if (!isset($solicitudesPendientesAgrupadas[$idClase])) {
        $solicitudesPendientesAgrupadas[$idClase] = [
            'id_clase' => $idClase,
            'fecha_solicitud' => $solicitud['fecha_solicitud'],
            'fecha_uso' => $solicitud['fecha_uso'],
            'curso' => $solicitud['nombre_curso'],
            'justificacion' => $solicitud['justificacion'],
            'solicitantes' => [],
            'reactivos' => [],
            'estado' => $solicitud['estado']
        ];
    }

    if (!in_array($solicitud['nombre_usuario'], $solicitudesPendientesAgrupadas[$idClase]['solicitantes'])) {
        $solicitudesPendientesAgrupadas[$idClase]['solicitantes'][] = $solicitud['nombre_usuario'];
    }

    $solicitudesPendientesAgrupadas[$idClase]['reactivos'][] = [
        'id_solicitud' => $solicitud['id_solicitud'], 
        'nombre' => $solicitud['nombre_reactivo'],
        'cantidad' => $solicitud['cantidad_solicitada'],
        'fiscalizado' => $solicitud['es_fiscalizado'],
        'estado' => $solicitud['estado'],
    ];
}
    
    require __DIR__ . '/../views/solicitudesVista.php';
    }
public function actualizarEstadoSolicitud() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {



        $estado = isset($_POST['estado']) ? trim($_POST['estado']) : null;
        $nota = isset($_POST['nota']) ? trim($_POST['nota']) : null;
        $id_usuario_decision = $_SESSION['idusuario'] ?? null;
        $ids_solicitud = isset($_POST['valor']) ? json_decode($_POST['valor'], true) : [];
       

        if (!is_array($ids_solicitud) || !$estado || !$id_usuario_decision) {
            http_response_code(400);
            echo "Datos inválidos";
            return;
        }

        $solicitudModel = new ClaseModel();
        $resultadoGlobal = true;

        foreach ($ids_solicitud as $id_solicitud) {
            $resultado = $solicitudModel->actualizarEstadoSolicitud2((int)$id_solicitud, $id_usuario_decision, $estado, $nota);
            if (!$resultado) {
                $resultadoGlobal = false;
            }
        }

        if ($resultadoGlobal) {
            http_response_code(200);
            echo "Solicitudes actualizadas correctamente";
        } else {
            http_response_code(500);
            echo "Error al actualizar una o más solicitudes";
        }
    } else {
        http_response_code(405);
        echo "Método no permitido";
    }
}

}
?>