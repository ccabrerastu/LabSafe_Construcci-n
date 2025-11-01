<?php
require_once 'vendor/autoload.php';
require_once 'model/usuarioModel.php';
require_once 'model/ReactivoModel.php';
require_once 'model/MaterialModel.php';
require_once 'model/ClaseModel.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ClaseControlador {
   private $reactivoModel;
   private $materialModel;
   private $claseModel;


    public function __construct()
    {
        $this->reactivoModel = new ReactivoModel();
        $this->materialModel = new MaterialModel();
        $this->claseModel = new ClaseModel();

    }
    public function registrarClase() {
     if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $reactivos = $this->reactivoModel->obtenerReactivos();
    $materiales = $this->materialModel->getAllMaterialesList();
    require __DIR__ . '/../views/registrarClaseVista.php';
} 

public function verClasesSemanaActual() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idUsuario = $_SESSION['id_usuario'] ?? null;

    if (!$idUsuario) {
        $_SESSION['status_message'] = "Usuario no autenticado.";
        header("Location: index.php?c=Login&a=index");
        exit;
    }

    $clasesSemana = $this->claseModel->obtenerClasesConDetalle($idUsuario);

    require __DIR__ . '/../views/DashboardUVista.php';
}
public function guardarClase() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idUsuario = $_POST['id_usuario'] ?? null;
        $docente = $_POST['nombre_docente'] ?? '';
        $fecha = $_POST['fecha_clase'] ?? '';
        $diaSemana = date('w', strtotime($fecha));

        if ($diaSemana == 0) {
            $_SESSION['status_message'] = "No se permite registrar clases los días domingo.";
            header("Location: index.php?c=Clase&a=registrarClase");
            exit;
        }

        $hoy = new DateTime();
        $fechaClase = DateTime::createFromFormat('Y-m-d', $fecha);

        if (!$fechaClase) {
            $_SESSION['status_message'] = "Fecha de clase inválida.";
            header("Location: index.php?c=Clase&a=registrarClase");
            exit;
        }

        $intervalo = $hoy->diff($fechaClase);
        $diasDiferencia = (int)$intervalo->format('%r%a');

        if ($diasDiferencia < 15) {
            $_SESSION['status_message'] = "Las clases deben registrarse con al menos 15 días de anticipación.";
            header("Location: index.php?c=Clase&a=registrarClase");
            exit;
        }

        $laboratorioId = $_POST['laboratorio'] ?? '';
        $horaInicio = $_POST['hora_inicio'] ?? '';
        $horaFin = $_POST['hora_fin'] ?? '';
        $reactivosUsados = $_POST['reactivo_cantidad'] ?? [];
        $materialesUsados = $_POST['material_cantidad'] ?? [];
        $idCurso = $_POST['curso'] ?? null;
        $justificacion = trim($_POST['justificacion'] ?? '');
        $bloqueHorario = $_POST['bloque_horario'] ?? '';

        if ($bloqueHorario && strpos($bloqueHorario, '-') !== false) {
            list($horaInicio, $horaFin) = explode('-', $bloqueHorario);
        } else {
            $horaInicio = '';
            $horaFin = '';
        }

        if (empty($fecha) || empty($horaInicio) || empty($horaFin) || empty($laboratorioId)) {
            $_SESSION['status_message'] = "Faltan datos obligatorios para registrar la clase.";
            header("Location: index.php?c=Clase&a=registrarClase");
            exit;
        }

        if ($this->claseModel->estaLaboratorioOcupado($fecha, $horaInicio, $horaFin, $laboratorioId)) {
            $_SESSION['status_message'] = "Ya existe una clase registrada en ese horario y laboratorio.";
            header("Location: index.php?c=Clase&a=registrarClase");
            exit;
        }

        $idClase = $this->claseModel->registrarClase($idUsuario, $fecha, $horaInicio, $horaFin, $laboratorioId, $idCurso, $justificacion);

        // --- LÓGICA PARA REDUCIR EL STOCK DE MATERIALES ---
        foreach ($materialesUsados as $idMaterial => $cantidad) {
            if ($cantidad > 0) {
                $this->claseModel->registrarMaterialesClase($idClase, [$idMaterial => $cantidad]);
                // Obtener la cantidad actual del material
                $materialActual = $this->materialModel->getMaterialById($idMaterial); // Asumiendo que MaterialModel tiene este método
                if ($materialActual) {
                    $nuevaCantidad = $materialActual->cantidad_stock - $cantidad;
                    // Asegurarse de que el stock no sea negativo
                    if ($nuevaCantidad < 0) $nuevaCantidad = 0;
                    $this->materialModel->actualizarCantidadStock($idMaterial, $nuevaCantidad); // Asumiendo MaterialModel tiene este método
                }
            }
        }

        // --- LÓGICA PARA REDUCIR EL STOCK DE REACTIVOS ---
        $reactivosRegistrados = [];
        $reactivosFiscalizados = [];

        foreach ($reactivosUsados as $idReactivo => $cantidad) {
            if ($cantidad <= 0) continue;
            $nombreReactivo = $this->claseModel->obtenerNombreReactivo($idReactivo);

            if ($this->claseModel->esFiscalizado($idReactivo)) {
                $this->claseModel->registrarSolicitudFiscalizado($idClase, $idReactivo, $cantidad, $idUsuario);
                $reactivosFiscalizados[] = $nombreReactivo;
            } else {
                $this->claseModel->registrarReactivosClase($idClase, [$idReactivo => $cantidad]);
                $reactivosRegistrados[] = $nombreReactivo;
                // Obtener la cantidad actual del reactivo
                $reactivoActual = $this->reactivoModel->obtenerReactivoPorId($idReactivo);
                if ($reactivoActual) {
                    $nuevaCantidad = $reactivoActual['cantidad'] - $cantidad;
                    // Asegurarse de que el stock no sea negativo
                    if ($nuevaCantidad < 0) $nuevaCantidad = 0;
                    $this->reactivoModel->actualizarCantidad($idReactivo, $nuevaCantidad);
                }
            }
        }
        // Se eliminó el bucle de reactivos duplicado aquí

        $msg = "Clase registrada.";
        if (!empty($reactivosRegistrados)) {
            $msg .= "<br>Reactivos registrados y stock actualizado: " . implode(", ", $reactivosRegistrados) . ".";
        }
        if (!empty($reactivosFiscalizados)) {
            $msg .= "<br>Reactivos fiscalizados requieren aprobación: " . implode(", ", $reactivosFiscalizados) . ".";
        }
        if (!empty($materialesUsados)) {
            $msg .= "<br>Stock de materiales actualizado.";
        }
        

        $_SESSION['status_message'] = $msg;
        header("Location: index.php?c=Clase&a=registrarClase");
        exit;
    }
}
public function registrarReactivoSolicitudAceptada2()
{
    header('Content-Type: application/json'); 

    try {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }

        $idSolicitud = $_POST['id_solicitud'] ?? null;

        if (!$idSolicitud) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de solicitud no proporcionado.']);
            return;
        }

        $solicitud = $this->claseModel->obtenerSolicitudPorId($idSolicitud);

        if (!$solicitud || strtolower(trim($solicitud['estado'])) !== 'aceptada') {
            http_response_code(403);
            echo json_encode(['error' => 'Solo se pueden registrar solicitudes aceptadas.']);
            return;
        }

        $registrado = $this->claseModel->registrarReactivoEnClase(
            $solicitud['id_clase'],
            $solicitud['id_reactivo'],
            $solicitud['cantidad_solicitada']
        );

        if ($registrado) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'No se pudo registrar el reactivo.']);
        }
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}
public function registrarReactivoSolicitudAceptada()
{
    header('Content-Type: application/json');

    try {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }

        $idSolicitud = $_POST['id_solicitud'] ?? null;

        if (!$idSolicitud) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de solicitud no proporcionado.']);
            return;
        }

        $solicitud = $this->claseModel->obtenerSolicitudPorId($idSolicitud);

        if (!$solicitud || strtolower(trim($solicitud['estado'])) !== 'aceptada') {
            http_response_code(403);
            echo json_encode(['error' => 'Solo se pueden registrar solicitudes aceptadas.']);
            return;
        }

        $idClase = $solicitud['id_clase'];

        $reactivos = $this->claseModel->obtenerSolicitudesPorClase($idClase);

        $errores = [];
        foreach ($reactivos as $r) {
            $registrado = $this->claseModel->registrarReactivoEnClase($idClase, $r['id_reactivo'], $r['cantidad_solicitada']);

            if (!$registrado) {
                $errores[] = "No se pudo registrar reactivo ID: {$r['id_reactivo']}";
            }
        }

        if (empty($errores)) {
            $this->claseModel->actualizarEstadoSolicitudesPorClase($idClase, 'Registrado');

            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => implode('; ', $errores)]);
        }
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Excepción: ' . $e->getMessage()]);
    }
}
public function clasesRegistradas() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $clasesRegistradas = $this->claseModel->obtenerClasesConFichaYLaboratorio();

    require __DIR__ . '/../views/clasesRegistradasVista.php';
}
}
?>