<?php
// Archivo para obtener los datos de conexión desde el .env
// Camila, Requerimiento 01 "Iniciar Sesion"  16/09/25
// Se carga automáticamente la librería dotenv para usar variables de entorno desde el archivo .env
require_once __DIR__ . '/../vendor/autoload.php';

// Se crea una instancia de Dotenv y se cargan las variables de entorno definidas en el archivo .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

class Conexion {
    // Propiedad privada para mantener la conexión activa
    private $conexion;

    public function __construct() {
        // Se obtienen los datos de conexión desde las variables de entorno
        $host = $_ENV['DB_HOST'];
        $usuario = $_ENV['DB_USER'];
        $contrasena = $_ENV['DB_PASS'];
        $base_de_datos = $_ENV['DB_NAME'];

        $this->conexion = new mysqli($host, $usuario, $contrasena, $base_de_datos);

        if ($this->conexion->connect_error) {
            die("Error en la conexión: " . $this->conexion->connect_error);
        }
    }

    /**
     * Método getConexion
     * Retorna la conexión activa a la base de datos para ser utilizada en otras clases.
     */
    public function getConexion() {
        return $this->conexion;
    }
}
?>
