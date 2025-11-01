<?php
require_once __DIR__ . '/../model/ReactivoModel.php'; 


class ReactivoControlador  {

    private $reactivoModel;

    public function __construct()
    {
        $this->reactivoModel = new ReactivoModel();
    }

    // Req Funcional 4 - Gestionar reactivos, Camila, 08/08/25

    // Si el usuario es admin el sistema le mostrará la vista de gestionar
    // para agregar o editar. 
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        $isAdmin = (isset($_SESSION['idRol']) && $_SESSION['idRol'] == 2);
        $statusMessage = $_SESSION['status_message'] ?? null;
        unset($_SESSION['status_message']);
        $filtro = isset($_GET['filtro']) ? $_GET['filtro'] : null;
            if ($filtro === '0' || $filtro === '1') {
            $reactivos = $this->reactivoModel->obtenerPorFiscalizado($filtro);
        } else {
            $reactivos = $this->reactivoModel->obtenerReactivos(); 
        }
    
        $baseUrl = "/";
    
        if ($isAdmin) {
            require __DIR__ . '/../views/gestionarReactivosVista.php';
        } else {
            require __DIR__ . '/../views/visualizarReactivosVista.php';
      
        }
    }

    public function registrarClase() {
    $reactivos = $this->reactivoModel->obtenerReactivos();
    
    require __DIR__ . '/../views/registrarClaseVista.php';
} 
    public function mostrarReactivosCriticos() {
        $reactivos = $this->modelo->obtenerReactivosCriticos();
        require_once 'views/DashboardAVista.php';
    }

  public function verificarNombre() {
        $nombre = isset($_GET['nombre']) ? trim($_GET['nombre']) : '';

        $response = ['existe' => false];

        if (!empty($nombre)) {
            $existe = $this->reactivoModel->existeReactivoPorNombre($nombre);
            $response['existe'] = $existe;
        }

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }


public function crearReactivo() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre_reactivo'] ?? '';
        $formula_quimica = $_POST['formula_quimica'] ?? '';
        $concentracion = $_POST['concentracion_pureza'] ?? '';
        $idunidamedida = $_POST['unidad_medida'] ?? 0;
        $numero_onu = $_POST['numero_onu'] ?? '';
        $cantidad = $_POST['cantidad'] ?? 0;
        $fecha_vencimiento = $_POST['fecha_caducidad'] ?? '';
        $fecha_recepcion = $_POST['fecha_recepcion'] ?? '';
        $es_fiscalizado = isset($_POST['tipo_reactivo']) ? (int)$_POST['tipo_reactivo'] : 0;
        $id_estado = $_POST['estado_reactivo'] ?? 0;
        $fichatecnica = $_POST['ficha_tecnica_ref'] ?? '';
        $fichaseguridad = $_POST['ficha_seguridad_ref'] ?? '';
        $formErrors = [];
        $normanfpa = '';

        // ✅ Validar cantidad máxima
        if ($cantidad > 100) {
            $formErrors['cantidad'] = 'Ingresa una cantidad menor o igual a 100.';
        }

      
        // ✅ Validar imagen NFPA
        if (isset($_FILES['norma_nfpa_img']) && $_FILES['norma_nfpa_img']['error'] === UPLOAD_ERR_OK) {
            $archivo = $_FILES['norma_nfpa_img'];
            $nombreArchivo = basename($archivo['name']);
            $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($extension, $permitidas) && $archivo['size'] <= 2 * 1024 * 1024) {
                $directorioDestino = 'assets/imagenes/nfpa/';
                if (!is_dir($directorioDestino)) {
                    mkdir($directorioDestino, 0777, true);
                }

                $nombreUnico = uniqid('nfpa_', true) . '.' . $extension;
                $rutaCompleta = $directorioDestino . $nombreUnico;

                if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
                    $normanfpa = $rutaCompleta;
                } else {
                    $formErrors['norma_nfpa_img'] = 'Error al mover el archivo.';
                }
            } else {
                $formErrors['norma_nfpa_img'] = 'Formato no válido o archivo demasiado grande.';
            }
        } else {
            $formErrors['norma_nfpa_img'] = 'Debe subir una imagen.';
        }

        // ❌ Si hay errores, cargar la vista nuevamente
        if (!empty($formErrors)) {
            $_SESSION['status_message'] = implode('<br>', $formErrors);
            require_once 'views/agregarReactivoVista.php';
            return;
        }

        // Guardar en la base de datos si todo está correcto
        $resultado = $this->reactivoModel->crearReactivo(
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

        $_SESSION['status_message'] = $resultado
            ? "Reactivo creado correctamente."
            : "Hubo un problema al crear el reactivo.";

        header("Location: index.php?c=Reactivo&a=index");
        exit;
    }
}

    public function actualizarReactivo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_reactivo = $_POST['id_reactivo'] ?? 0;
            $nombre = $_POST['nombre'] ?? '';
            $formula_quimica = $_POST['formula_quimica'] ?? '';
            $cantidad = $_POST['cantidad'] ?? 0;
            $fecha_vencimiento = $_POST['fecha_vencimiento'] ?? '';
            $es_fiscalizado = isset($_POST['es_fiscalizado']) ? (int)$_POST['es_fiscalizado'] : 0; // Nuevo
            $id_lab = $_POST['id_lab'] ?? 0; // Nuevo

            $fichatecnica = trim($_POST['ficha_tecnica_ref_modal'] ?? ''); // Nuevo, de un campo específico del modal
            $fichaseguridad = trim($_POST['ficha_seguridad_ref_modal'] ?? ''); // Nuevo, de un campo específico del modal
            $normanfpa = ''; // Inicializar la variable a vacío por defecto

            // 1. Intentar obtener la ruta NFPA actual desde el campo oculto del modal
            // Esto es crucial para si NO se sube una nueva imagen.
            if (isset($_POST['normanfpa_modal']) && !empty($_POST['normanfpa_modal'])) {
                $normanfpa = trim($_POST['normanfpa_modal']?? '');
                error_log("DEBUG: NFPA Modal (existente) detectada: " . $normanfpa);
            }

            // 2. Procesar nueva imagen subida (si existe y es válida)
            if (isset($_FILES['norma_nfpa_img_modal']) && $_FILES['norma_nfpa_img_modal']['error'] === UPLOAD_ERR_OK) {
                $archivo = $_FILES['norma_nfpa_img_modal'];
                $nombreArchivo = basename($archivo['name']);
                $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
                $permitidas = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($extension, $permitidas) && $archivo['size'] <= 2 * 1024 * 1024) {
                    $directorioDestino = 'assets/imagenes/nfpa/';
                    if (!is_dir($directorioDestino)) {
                        mkdir($directorioDestino, 0777, true); // Asegurar permisos si se crea
                    }

                    $nombreUnico = uniqid('nfpa_', true) . '.' . $extension;
                    $rutaCompleta = $directorioDestino . $nombreUnico;

                    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
                        $normanfpa = $rutaCompleta; // ¡Esta es la nueva ruta! Sobrescribe la existente si aplica
                        error_log("DEBUG: Nueva NFPA subida y ruta asignada: " . $normanfpa);
                    } else {
                        error_log("ERROR: Falló move_uploaded_file para NFPA: " . $archivo['name']);
                        $_SESSION['status_message'] = ['type' => 'error', 'text' => "Error al subir la nueva imagen NFPA (problema de servidor/permisos)."];
                    }
                } else {
                    error_log("ERROR: NFPA subida: Formato no válido o tamaño excesivo: " . $archivo['name']);
                    $_SESSION['status_message'] = ['type' => 'error', 'text' => "La imagen NFPA debe ser JPG, PNG o GIF y no exceder 2MB."];
                }
            } elseif (isset($_FILES['norma_nfpa_img_modal']) && $_FILES['norma_nfpa_img_modal']['error'] !== UPLOAD_ERR_NO_FILE) {
                // Capturar otros errores de subida que no sean UPLOAD_ERR_NO_FILE (que significa que no se seleccionó archivo)
                $upload_error = $_FILES['norma_nfpa_img_modal']['error'];
                error_log("ERROR: NFPA subida: Error inesperado (" . $upload_error . ") para: " . ($_FILES['norma_nfpa_img_modal']['name'] ?? 'N/A'));
                $_SESSION['status_message'] = ['type' => 'error', 'text' => "Error inesperado al subir la imagen NFPA. Código: " . $upload_error];
            }
            // --- FIN DE LA LÓGICA REFORZADA PARA NORMA NFPA ---

            error_log("DEBUG: Valor final de \$normanfpa antes de actualizar en modelo: " . $normanfpa);


            // Validaciones básicas
            if ($id_reactivo === 0) {
                $_SESSION['status_message'] = ['type' => 'error', 'text' => "ID del reactivo no válido."];
                header("Location: index.php?c=Reactivo&a=index");
                exit;
            }
            if (empty($nombre) || empty($formula_quimica) || $cantidad === '' || empty($fecha_vencimiento)) {
                $_SESSION['status_message'] = ['type' => 'error', 'text' => "Los campos Nombre, Fórmula, Cantidad y Fecha de Vencimiento son obligatorios."];
                header("Location: index.php?c=Reactivo&a=index");
                exit;
            }

            error_log("DEBUG: Valor final de \$normanfpa antes de actualizar: " . $normanfpa);
            $resultado = $this->reactivoModel->actualizarReactivo(
                $id_reactivo,
                $nombre,
                $formula_quimica,
                $cantidad,
                $fecha_vencimiento,
                $es_fiscalizado,
                $fichatecnica,
                $fichaseguridad,
                $normanfpa, // Pasa la ruta (existente o nueva)
                $id_lab
            );

            if ($resultado) {
                $_SESSION['status_message'] = ['type' => 'success', 'text' => "Reactivo actualizado correctamente."];
            } else {
                $_SESSION['status_message'] = ['type' => 'error', 'text' => "Hubo un problema al actualizar el reactivo."];
            }

            header("Location: index.php?c=Reactivo&a=index");
            exit;
        }
        header("Location: index.php?c=Reactivo&a=index");
        exit;
 
    }
    
    // Req Funcional 4 - Gestionar reactivos , Camila, 08/08/25
    // Si el admin desea agregar un reactivo
    // Se mostrará esta vista mediante la carga del método create 

    public function create() {
        require_once 'views/agregarReactivoVista.php'; 
    }



    public function gestionarReactivos()
    {
        
        $modelo = new ReactivoModel();
        $reactivos = $modelo->obtenerReactivos(); 
        error_log("CONTENIDO DE \$reactivos: " . print_r($reactivos, true));
        require_once '/../views/gestionarReactivosVista.php';
    }
    
    public function obtenerReactivoPorId($id_reactivo) {
        $reactivo = $this->reactivoModel->obtenerReactivoPorId($id_reactivo);

        if ($reactivo) {
            echo "ID: " . $reactivo['id_reactivo'] . "<br>";
            echo "Nombre: " . $reactivo['nombre'] . "<br>";
            echo "Fórmula química: " . $reactivo['formula_quimica'] . "<br>";
           
        } else {
            echo "Reactivo no encontrado.";
        }
    }



    public function eliminarReactivo($id_reactivo) {
        $resultado = $this->reactivoModel->eliminarReactivo($id_reactivo);

        
        if ($resultado) {
            $_SESSION['status_message'] = ['type' => 'success', 'text' => 'Reactivo desactivado con éxito.']; // Mensaje de éxito
        } else {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Error al desactivar el reactivo. Puede que esté en uso o no exista.']; // Mensaje de error
        }
        header("Location: index.php?c=Reactivo&a=index");
        exit;
    }
    public function activarReactivo() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id_reactivo = $_GET['id'] ?? null;
        if (!$id_reactivo) {
            $_SESSION['status_message'] = "ID del reactivo no proporcionado para activar.";
            header("Location: index.php?c=Reactivo&a=index");
            exit;
        }

        // Llamamos al método del modelo para activar el reactivo
        $resultado = $this->reactivoModel->actualizarEstadoActivo($id_reactivo, 1); // 1 = true (activo)

        if ($resultado) {
            $_SESSION['status_message'] = "Reactivo activado con éxito.";
        } else {
            $_SESSION['status_message'] = "Error al activar el reactivo.";
        }

        header("Location: index.php?c=Reactivo&a=index");
        exit;
    }

    //Rq Funcional 4, Gestionar reactivo, búsqueda de fichas 
    
    //Ficha de técnica

    public function buscarFichaTecnica() {
        $nombre = $_GET['nombre'] ?? '';
        if (empty(trim($nombre))) {
            http_response_code(400);
            echo json_encode(['error' => 'Nombre vacío']);
            return;
        }
        echo $this->reactivoModel->buscarFichaTecnica($nombre);
    }

    //Ficha de seguridad
    
    public function buscarFichaSeguridad() {
        $nombre = $_GET['nombre'] ?? '';
        if (empty(trim($nombre))) {
            http_response_code(400);
            echo json_encode(['error' => 'Nombre vacío']);
            return;
        }
        echo $this->reactivoModel->buscarFichaSeguridad($nombre);
    }
public function actualizarReactivoDesdeModal() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        $tipo = $_POST['tipo'] ?? null;
        $valor = $_POST['valor'] ?? null;
        

        if ($id === null || $tipo === null || $valor === null) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            return;
        }

        $resultado = false;
        if ($tipo === 'stock') {
            $resultado = $this->reactivoModel->actualizarCantidad($id, $valor);
        } elseif ($tipo === 'fecha') {
            $resultado = $this->reactivoModel->actualizarFechaVencimiento($id, $valor);
        }

        if ($resultado) {
            header('Location: index.php?c=Dashboard&a=index');
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el reactivo.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    }
}

}
?>
 