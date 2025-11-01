<?php
// Este archivo es un endpoint SÓLO PARA PRUEBAS AUTOMATIZADAS
// Ubicación: /core/get_verification_code.php

// Ajusta la ruta para que coincida con la ubicación de tu modelo
require_once '../model/UsuarioModel.php'; 

// Obtiene el código institucional desde la URL (ej: ?userId=718187)
$userId = $_GET['userId'] ?? null;

if (!$userId) {
    http_response_code(400); // Bad Request
    echo "Error: Se requiere el parámetro userId.";
    exit;
}

try {
    $modelo = new UsuarioModel();
    // Usamos el nuevo método que creamos en el modelo
    $codigo = $modelo->obtenerCodigoVerificacionPorUsuario($userId);

    if ($codigo) {
        // Imprime el código directamente para que Cypress pueda leerlo
        echo $codigo;
    } else {
        http_response_code(404); // Not Found
        echo "Error: Código no encontrado para el usuario.";
    }
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo "Error de servidor: " . $e->getMessage();
}
?>