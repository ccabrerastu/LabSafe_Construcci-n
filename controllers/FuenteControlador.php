<?php
require_once __DIR__ . '/../model/FuenteModel.php';

class FuenteControlador {
    private $fuenteModel;
    private $superAdminCode = '212324'; // Código institucional del super administrador

    public function __construct() {
        $this->fuenteModel = new FuenteModel();
    }

    private function checkSuperAdminAccess() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['codigo_institucional']) || $_SESSION['codigo_institucional'] !== $this->superAdminCode) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Acceso denegado. Solo el super administrador puede gestionar fuentes.'];
            header("Location: index.php?c=Dashboard&a=index"); // Redirige a una página segura
            exit();
        }
    }

    public function index() {
        $this->checkSuperAdminAccess();

        $fuentes = $this->fuenteModel->getAllFuentes();
        $statusMessage = $_SESSION['status_message'] ?? null;
        unset($_SESSION['status_message']);

        require __DIR__ . '/../views/gestionarFuentesVista.php';
    }

    public function agregar() {
        $this->checkSuperAdminAccess();

        $statusMessage = $_SESSION['status_message'] ?? null;
        unset($_SESSION['status_message']);

        require __DIR__ . '/../views/agregarFuenteVista.php';
    }

    public function guardar() {
        $this->checkSuperAdminAccess();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dominio = trim($_POST['dominio'] ?? '');

            if (empty($dominio)) {
                $_SESSION['status_message'] = ['type' => 'error', 'text' => 'El dominio no puede estar vacío.'];
            } else {
                if ($this->fuenteModel->addFuente($dominio)) {
                    $_SESSION['status_message'] = ['type' => 'success', 'text' => 'Dominio agregado correctamente.'];
                } else {
                    // El mensaje de error ya se estableció en el modelo si el dominio ya existe
                    if (!isset($_SESSION['status_message'])) {
                         $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Hubo un problema al agregar el dominio.'];
                    }
                }
            }
            header("Location: index.php?c=Fuente&a=index");
            exit();
        }
        header("Location: index.php?c=Fuente&a=agregar"); // Redirigir si no es POST
        exit();
    }

    public function editar() {
        $this->checkSuperAdminAccess();

        $id_fuente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id_fuente) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'ID de fuente inválido.'];
            header("Location: index.php?c=Fuente&a=index");
            exit();
        }

        $fuente = $this->fuenteModel->getFuenteById($id_fuente);
        if (!$fuente) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Fuente no encontrada.'];
            header("Location: index.php?c=Fuente&a=index");
            exit();
        }

        $statusMessage = $_SESSION['status_message'] ?? null;
        unset($_SESSION['status_message']);

        require __DIR__ . '/../views/agregarFuenteVista.php'; // Reutilizamos la vista de agregar para editar
    }

    public function actualizar() {
        $this->checkSuperAdminAccess();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_fuente = filter_input(INPUT_POST, 'id_fuente', FILTER_VALIDATE_INT);
            $dominio = trim($_POST['dominio'] ?? '');

            if (!$id_fuente || empty($dominio)) {
                $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Datos inválidos para actualizar.'];
            } else {
                if ($this->fuenteModel->updateFuente($id_fuente, $dominio)) {
                    $_SESSION['status_message'] = ['type' => 'success', 'text' => 'Dominio actualizado correctamente.'];
                } else {
                    // El mensaje de error ya se estableció en el modelo si el dominio ya existe
                    if (!isset($_SESSION['status_message'])) {
                        $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Hubo un problema al actualizar el dominio.'];
                    }
                }
            }
            header("Location: index.php?c=Fuente&a=index");
            exit();
        }
        header("Location: index.php?c=Fuente&a=index"); // Redirigir si no es POST
        exit();
    }

    public function eliminar() {
        $this->checkSuperAdminAccess();

        $id_fuente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id_fuente) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'ID de fuente inválido para eliminar.'];
            header("Location: index.php?c=Fuente&a=index");
            exit();
        }

        if ($this->fuenteModel->deleteFuente($id_fuente)) {
            $_SESSION['status_message'] = ['type' => 'success', 'text' => 'Dominio eliminado correctamente.'];
        } else {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'Hubo un problema al eliminar el dominio. Puede estar en uso.'];
        }
        header("Location: index.php?c=Fuente&a=index");
        exit();
    }
}
?>