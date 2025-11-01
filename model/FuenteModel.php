<?php
require_once __DIR__ . '/../config/database.php';

class FuenteModel {
    private $conexion;

    public function __construct() {
        try {
            $db = new Conexion();
            $this->conexion = $db->getConexion();
        } catch (Exception $e) {
            error_log("Error de conexión en FuenteModel: " . $e->getMessage());
            die("Error crítico: No se pudo conectar a la base de datos.");
        }
    }

    /**
     * Obtiene todos los dominios de la tabla tbFuentes.
     * @return array Un array de objetos (dominios).
     */
    public function getAllFuentes() {
        $fuentes = [];
        $sql = "SELECT id_fuente, dominio FROM tbFuentes ORDER BY dominio ASC";
        $result = $this->conexion->query($sql);

        if ($result) {
            while ($row = $result->fetch_object()) {
                $fuentes[] = $row;
            }
            $result->free();
        } else {
            error_log("Error al obtener fuentes: " . $this->conexion->error);
        }
        return $fuentes;
    }

    /**
     * Obtiene un dominio por su ID.
     * @param int $id_fuente El ID del dominio.
     * @return object|null El objeto del dominio o null si no se encuentra.
     */
    public function getFuenteById($id_fuente) {
        $sql = "SELECT id_fuente, dominio FROM tbFuentes WHERE id_fuente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando getFuenteById: " . $this->conexion->error);
            return null;
        }
        $stmt->bind_param("i", $id_fuente);
        $stmt->execute();
        $result = $stmt->get_result();
        $fuente = $result->fetch_object();
        $stmt->close();
        return $fuente;
    }

    /**
     * Agrega un nuevo dominio.
     * @param string $dominio El nombre del dominio a agregar.
     * @return bool True si la operación fue exitosa, false de lo contrario.
     */
    public function addFuente($dominio) {
        // Verificar si el dominio ya existe para evitar duplicados
        $sql_check = "SELECT COUNT(*) FROM tbFuentes WHERE dominio = ?";
        $stmt_check = $this->conexion->prepare($sql_check);
        if (!$stmt_check) {
            error_log("Error preparando check de dominio: " . $this->conexion->error);
            return false;
        }
        $stmt_check->bind_param("s", $dominio);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($count > 0) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'El dominio ya existe.'];
            return false; // El dominio ya existe
        }

        $sql = "INSERT INTO tbFuentes (dominio) VALUES (?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando addFuente: " . $this->conexion->error);
            return false;
        }
        $stmt->bind_param("s", $dominio);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Error ejecutando addFuente: " . $stmt->error);
        }
        $stmt->close();
        return $success;
    }

    /**
     * Actualiza un dominio existente.
     * @param int $id_fuente El ID del dominio a actualizar.
     * @param string $dominio El nuevo nombre del dominio.
     * @return bool True si la operación fue exitosa, false de lo contrario.
     */
    public function updateFuente($id_fuente, $dominio) {
        // Verificar si el nuevo dominio ya existe para otro ID
        $sql_check = "SELECT COUNT(*) FROM tbFuentes WHERE dominio = ? AND id_fuente != ?";
        $stmt_check = $this->conexion->prepare($sql_check);
        if (!$stmt_check) {
            error_log("Error preparando check de dominio para update: " . $this->conexion->error);
            return false;
        }
        $stmt_check->bind_param("si", $dominio, $id_fuente);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($count > 0) {
            $_SESSION['status_message'] = ['type' => 'error', 'text' => 'El dominio ya existe para otro registro.'];
            return false; // El dominio ya existe para otro registro
        }

        $sql = "UPDATE tbFuentes SET dominio = ? WHERE id_fuente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando updateFuente: " . $this->conexion->error);
            return false;
        }
        $stmt->bind_param("si", $dominio, $id_fuente);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Error ejecutando updateFuente: " . $stmt->error);
        }
        $stmt->close();
        return $success;
    }

    /**
     * Elimina un dominio por su ID.
     * @param int $id_fuente El ID del dominio a eliminar.
     * @return bool True si la operación fue exitosa, false de lo contrario.
     */
    public function deleteFuente($id_fuente) {
        $sql = "DELETE FROM tbFuentes WHERE id_fuente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando deleteFuente: " . $this->conexion->error);
            return false;
        }
        $stmt->bind_param("i", $id_fuente);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Error ejecutando deleteFuente: " . $stmt->error);
            // Puedes agregar más lógica aquí si hay restricciones de clave foránea
        }
        $stmt->close();
        return $success;
    }
}
?>