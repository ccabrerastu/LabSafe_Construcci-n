<?php
require_once __DIR__ . '/../model/MaterialModel.php';

class MaterialControlador {

    public function index() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        $isAdmin = (isset($_SESSION['idRol']) && $_SESSION['idRol'] == 2);

        $materialModel = new MaterialModel();
        $materiales = $materialModel->getAllMaterialesList();

        $statusMessage = $_SESSION['status_message'] ?? null;
        unset($_SESSION['status_message']);  

        if ($isAdmin) {
            require __DIR__ . '/../views/gestionarMaterialesVista.php';
        } else {
            require __DIR__ . '/../views/visualizarMaterialesVista.php';
             
        }
    }



    //Rq Funcional 4 - Gestionar y visualizar materiales de laboratorio , Ivan, 08/08/25
    //Esta función valida y procesa un formulario para registrar un nuevo material, y 
    // lo guarda en la base de datos si los datos son válidos.
public function agregarMateriales() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $id_tipo_material = isset($_POST['id_tipo_material']) ? intval($_POST['id_tipo_material']) : 0;
        $cantidad_stock = isset($_POST['cantidad_stock']) ? intval($_POST['cantidad_stock']) : 0;

        // ✅ Nueva validación para cantidad > 100
        if ($cantidad_stock > 100) {
            $_SESSION['status_message'] = "Ingresa una cantidad menor a 100";
            // Redirige para mostrar el modal en la vista
            header("Location: index.php?c=Material&a=index");
            exit;
        }

        if ($nombre !== '' && $id_tipo_material > 0 && $cantidad_stock >= 0) {
            $materialModel = new MaterialModel();
            $resultado = $materialModel->agregarMaterial($nombre, $id_tipo_material, $cantidad_stock);

            if ($resultado) {
                $_SESSION['status_message'] = "Material agregado correctamente.";
            } else {
                $_SESSION['status_message'] = "El material con ese nombre ya existe.";
            }
        } else {
            $_SESSION['status_message'] = "Datos inválidos. Verifique los campos.";
        }

        header("Location: index.php?c=Material&a=index");
        exit;
    }
}


    public function agregarMaterial(){
        require __DIR__ . '/../views/agregarMaterialVista.php';
    }
public function verificarNombre() {
    $materialModel = new MaterialModel();
    header('Content-Type: application/json');

    $nombre = trim($_GET['nombre'] ?? '');
    if ($nombre === '') {
        echo json_encode(['error' => 'Nombre vacío']);
        return;
    }

    try {
        // Usa la variable local directamente, sin $this->
        $existe = $materialModel->existeMaterialPorNombre($nombre);
        echo json_encode(['existe' => $existe]);
    } catch (Exception $e) {
        error_log("Error en verificarNombre: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Error interno del servidor']);
    }
}
    //Rq Funcional 4 - Gestionar y visualizar materiales de laboratorio , Ivan, 08/08/25
    //Esta función valida y procesa los datos enviados por formulario para actualizar un material existente en la base de datos, mostrando un mensaje según el resultado.
    public function actualizarMaterial() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            
            $id = isset($_POST['id_material']) ? intval($_POST['id_material']) : 0;
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $id_tipo_material = isset($_POST['id_tipo_material']) ? intval($_POST['id_tipo_material']) : 0;
            $cantidad_stock = isset($_POST['cantidad_stock']) ? intval($_POST['cantidad_stock']) : 0;
            
            if ($id > 0 && $nombre !== '' && $id_tipo_material > 0 && $cantidad_stock >= 0) {
                $materialModel = new MaterialModel();
                $resultado = $materialModel->actualizarMaterial($id, $nombre, $id_tipo_material, $cantidad_stock);
    
                if ($resultado) {
                    $_SESSION['status_message'] = "Material actualizado correctamente.";
                } else {
                    $_SESSION['status_message'] = "Hubo un problema al actualizar el material.";
                }
            } else {
                $_SESSION['status_message'] = "Datos inválidos. Verifique los campos.";
            }
    
            header("Location: index.php?c=Material&a=index");
            exit;
        }
    }

}
?>
