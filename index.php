<?php
// Rq Funcional 01 "Iniciar Sesión", Camila 16/09/25
// En este archivo se carga el primer metodo que muestra la vista del login, según lo definido en routes.php
// Se incluyen los archivos de configuración, rutas y el controlador principal de inicio de sesión.
require_once 'config/config.php'; 
require_once "core/routes.php";
require_once "controllers/LoginControlador.php";


try {
    // Verifica si en la URL se ha especificado un controlador (parámetro 'c')
    if (isset($_GET['c'])) {
        $controlador = cargarControlador($_GET['c']);

        // Verifica si se ha especificado una acción (parámetro 'a')
        if (isset($_GET['a'])) {
            if (isset($_GET['id'])) {
                cargarAccion($controlador, $_GET['a'], $_GET['id']);
            } else {
           
                cargarAccion($controlador, $_GET['a']);
            }
        } else {
            // Si no se especifica una acción, se ejecuta la acción principal por defecto
            cargarAccion($controlador, ACCION_PRINCIPAL);  
        }
    } else {
        // Rq Funcional 01 "Iniciar Sesión", Camila 16/09/25
        // En este archivo se carga el primer metodo que muestra la vista del login, según lo definido en routes.php
        // Se incluyen los archivos de configuración, rutas y el controlador principal de inicio de sesión.
        // Si no se especifica un controlador en la URL, se carga el controlador y acción principal por defecto
        $controlador = cargarControlador(CONTROLADOR_PRINCIPAL);  
        $accionTmp = ACCION_PRINCIPAL; 
        $controlador->$accionTmp();  
    }
} catch (Exception $e) {    // Captura y muestra información detallada de cualquier excepción ocurrida
    echo "Error: " . $e->getMessage();
    echo "<br>";
    echo "Archivo: " . $e->getFile();
    echo "<br>";
    echo "Línea: " . $e->getLine();
}
?>
