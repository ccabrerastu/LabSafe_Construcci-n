<?php
require_once 'model/ClaseModel.php';

class DashboardControlador
{
     private $claseModel;
        public function __construct()
    {
       
        $this->claseModel = new ClaseModel();

    }
    public function Vista()
    {
        session_start();      
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit();
        }       
        if ($_SESSION['usuario'] === 'admin') {
            require 'views/DashboardA/Vista.php';
        } else {
            require 'views/DashboardU/Vista.php';
        }
    }
    // Obtiene el rango de fechas (lunes a viernes) de la semana seleccionada, 
    // recupera las clases programadas en ese periodo y carga la vista del dashboard administrativo.
    //Req. Funcional 01, Camila, 08/08/25

    public function index() {
            
    $reactivos = $_SESSION['reactivos'] ?? [];

    $semanaOffset = isset($_GET['semana']) ? intval($_GET['semana']) : 0;

    $lunesSemana = strtotime("monday this week +{$semanaOffset} week");
    $fechaInicioSemana = date('Y-m-d', $lunesSemana);
    $fechaFinSemana = date('Y-m-d', strtotime('+4 days', $lunesSemana)); // solo lunes a viernes

    $clasesSemana = $this->claseModel->obtenerClasesPorSemana($fechaInicioSemana, $fechaFinSemana);
    require 'views/DashboardAVista.php'; 
}
    // Inicia la sesión, valida que el usuario esté autenticado, 
    // obtiene el desplazamiento de semanas desde la URL, 
    // recupera del modelo las clases detalladas de ese usuario para la semana correspondiente 
    // y carga la vista del dashboard de usuario.
    //Req. Funcional 01, Camila, 08/08/25

    public function index2() {
    session_start();

    if (!isset($_SESSION['idusuario'])) {
        header("Location: index.php");
        exit();
    }

    $idUsuario = $_SESSION['idusuario'];
    
    // 🟡 Leer el desplazamiento semanal desde la URL
    $semanaOffset = isset($_GET['semana']) ? intval($_GET['semana']) : 0;

    // 🔵 Llamar al modelo con ese desplazamiento
    $clasesSemana = $this->claseModel->obtenerClasesConDetalle($idUsuario, $semanaOffset);
    
    require 'views/DashboardUVista.php';
    }
}
