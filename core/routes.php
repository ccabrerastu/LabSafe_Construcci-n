<?php

// Este método sirve para cargar dinámicamente un controlador según su nombre base.
// Verifica la existencia del archivo y de la clase, y devuelve una instancia del controlador correspondiente.
function cargarControlador($controlador) {
    $controlador = $controlador . "Controlador";
    $archivo = "controllers/" . $controlador . ".php";

    if (file_exists($archivo)) {
        require_once $archivo;
        if (class_exists($controlador)) {
            return new $controlador();
        } else {
            die("La clase '$controlador' no existe.");
        }
    } else {
        die("El archivo del controlador '$archivo' no fue encontrado.");
    }
}

// Este método sirve para ejecutar una acción (método) específica de un controlador ya cargado.
// Valida que la acción exista antes de llamarla, y permite pasar un parámetro opcional como argumento.
function cargarAccion($controlador, $accion, $id = null) {
    if (method_exists($controlador, $accion)) {
        if ($id !== null) {
            $controlador->$accion($id);
        } else {
            $controlador->$accion();
        }
    } else {
        die("La acción '$accion' no está definida en el controlador.");
    }
}
