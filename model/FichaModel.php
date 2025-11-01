<?php

require_once __DIR__ . '/../config/database.php';

class FichaModel {
    private $conexion;


    public function __construct() {
        try {
            $db = new Conexion();
            $this->conexion = $db->getConexion();
        } catch (Exception $e) {
            error_log("Error de conexión en FichaModel: " . $e->getMessage());
            die("Error crítico: No se pudo conectar a la base de datos.");
        }
    }

    /**
     * Obtiene las clases asociadas a un usuario.
     * @param int $idUsuario El ID del usuario.
     * @return array Un array de clases.
     */
    public function obtenerClasesDelUsuario($idUsuario) {
        $clases = [];

        $stmt = $this->conexion->prepare("SELECT
                                        c.idclase AS id_clase,
                                        c.fecha_clase AS fecha,
                                        c.hora_inicio,
                                        c.hora_fin,
                                        l.numero AS laboratorio,
                                        cu.nombre_curso AS curso
                                    FROM tbClase c
                                    INNER JOIN tbLaboratorio l ON c.id_laboratorio = l.id
                                    INNER JOIN tbCurso cu ON c.idcurso = cu.idcurso
                                    WHERE c.id_usuario = ?
                                    ORDER BY c.fecha_clase DESC");

        if ($stmt) {
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();

            while ($fila = $resultado->fetch_assoc()) {
                $clases[] = $fila;
            }

            $stmt->close();
        }

        return $clases;
    }

    /**
     * Obtiene los datos generales de una clase.
     * Este método ya no será la principal fuente para 'generarFichaVista',
     * pero se mantiene por si otras partes del código lo usan.
     * @param int $idClase El ID de la clase.
     * @return array|null Los datos de la clase o null si no se encuentra.
     */
    public function obtenerDatosClase($idClase) {
        $sql = "SELECT 
                    c.fecha_clase,
                    u.nombre AS nombre_docente,
                    u.apellido AS apellido_docente,
                    cu.nombre_curso
                FROM tbClase c
                JOIN tbUsuario u ON c.id_usuario = u.idusuario
                JOIN tbCurso cu ON c.idcurso = cu.idcurso
                WHERE c.idclase = ?";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idClase);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    /**
     * Obtiene los materiales usados en una clase.
     * @param int $idClase El ID de la clase.
     * @return array Un array de materiales.
     */
    public function obtenerMaterialesClase($idClase) {
        $sql = "SELECT m.nombre , mc.cantidad_usada as cantidad
                FROM tbClaseMaterial mc
                JOIN tbMateriales m ON mc.id_material = m.id_material
                WHERE mc.id_clase = ?";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idClase);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Obtiene los reactivos usados en una clase.
     * @param int $idClase El ID de la clase.
     * @return array Un array de reactivos.
     */
    public function obtenerReactivosClase($idClase) {
        $sql = "SELECT r.nombre, rc.cantidad_usada as cantidad
                FROM tbClaseReactivo rc
                JOIN tbReactivo r ON rc.id_reactivo = r.id_reactivo
                WHERE rc.id_clase = ?";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idClase);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Obtiene una ficha de práctica de la base de datos por el ID de la clase.
     * @param int $idClase El ID de la clase a buscar.
     * @return array|null Los datos de la ficha si se encuentra, o null.
     */
    public function obtenerFichaPracticaPorIdClase($idClase) {
        $sql = "SELECT id_ficha, id_usuario, fecha, id_clase, titulo, objetivo, procedimiento, preguntas, materiales, reactivos
                FROM tbFichaPractica
                WHERE id_clase = ?";
        
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando consulta: " . $this->conexion->error);
            return null;
        }
        
        $stmt->bind_param("i", $idClase);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ficha = $resultado->fetch_assoc();
        $stmt->close();

        if ($ficha) {
            // Manejo robusto del campo procedimiento
            if (empty($ficha['procedimiento']) || $ficha['procedimiento'] == '0') {
                $ficha['procedimiento'] = [];
            } else {
                $procedimiento = json_decode($ficha['procedimiento'], true);
                $ficha['procedimiento'] = (json_last_error() === JSON_ERROR_NONE) ? $procedimiento : [];
            }

            // Decodificar otros campos JSON
            $ficha['preguntas'] = json_decode($ficha['preguntas'], true) ?: [];
            $ficha['materiales'] = json_decode($ficha['materiales'], true) ?: [];
            $ficha['reactivos'] = json_decode($ficha['reactivos'], true) ?: [];
        }

        return $ficha;
    }

    /**
     * Guarda una nueva ficha de práctica en la base de datos.
     * @param int $idUsuario El ID del usuario que crea la ficha.
     * @param string $fecha La fecha de la ficha.
     * @param int $idClase El ID de la clase asociada.
     * @param string $titulo El título de la ficha.
     * @param string $objetivo El objetivo de la práctica.
     * @param array $procedimiento Un array de pasos (se guardará como JSON).
     * @param array $preguntas Un array de preguntas (se guardará como JSON).
     * @param array $materiales Un array de materiales (se guardará como JSON).
     * @param array $reactivos Un array de reactivos (se guardará como JSON).
     * @return bool True si la inserción fue exitosa, false de lo contrario.
     */
    public function obtenerFichaPracticaPorIdFicha($idFicha) { // <-- Nuevo método
        $sql = "SELECT id_ficha, id_usuario, fecha, id_clase, titulo, objetivo, procedimiento, preguntas, materiales, reactivos
                FROM tbFichaPractica
                WHERE id_ficha = ?"; // <-- Busca por id_ficha
        
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            error_log("Error preparando consulta obtenerFichaPracticaPorIdFicha: " . $this->conexion->error);
            return null;
        }
        
        $stmt->bind_param("i", $idFicha);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ficha = $resultado->fetch_assoc();
        $stmt->close();

        if ($ficha) {
            // Manejo robusto del campo procedimiento
            if (empty($ficha['procedimiento']) || $ficha['procedimiento'] == '0') {
                $ficha['procedimiento'] = [];
            } else {
                $procedimiento = json_decode($ficha['procedimiento'], true);
                $ficha['procedimiento'] = (json_last_error() === JSON_ERROR_NONE) ? $procedimiento : [];
            }

            // Decodificar otros campos JSON
            $ficha['preguntas'] = json_decode($ficha['preguntas'], true) ?: [];
            $ficha['materiales'] = json_decode($ficha['materiales'], true) ?: [];
            $ficha['reactivos'] = json_decode($ficha['reactivos'], true) ?: [];
        }

        return $ficha;
    }
    public function guardarFichaPractica($idUsuario, $fecha, $idClase, $titulo, $objetivo, $procedimiento, $preguntas, $materiales, $reactivos) {
    // Validación exhaustiva del procedimiento
    if (!is_array($procedimiento)) {
        error_log("Error: procedimiento debe ser array. Valor recibido: " . print_r($procedimiento, true));
        $procedimiento = [""]; // Array con cadena vacía como fallback
    }

    // Convertir arrays vacíos a array con cadena vacía para evitar "0"
    if (empty($procedimiento)) {
        $procedimiento = [""];
    }

    // Codificación JSON con manejo de errores estricto
    try {
        $procedimientoJson = json_encode($procedimiento, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $preguntasJson = json_encode($preguntas, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $materialesJson = json_encode($materiales, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $reactivosJson = json_encode($reactivos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (Exception $e) {
        error_log("Error codificando JSON: " . $e->getMessage());
        return false;
    }

    // Consulta SQL con logging
    $sql = "INSERT INTO tbFichaPractica (id_usuario, fecha, id_clase, titulo, objetivo, procedimiento, preguntas, materiales, reactivos)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    error_log("SQL a ejecutar: " . $sql);
    error_log("Valores: " . print_r([
        'procedimiento' => $procedimientoJson,
        'preguntas' => $preguntasJson,
        'materiales' => $materialesJson,
        'reactivos' => $reactivosJson
    ], true));

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) {
        error_log("Error preparando consulta: " . $this->conexion->error);
        return false;
    }

    // SOLUCIÓN IMPLEMENTADA - Cambio clave aquí:
    $null = null; // Variable auxiliar para bind_param
    
    // Modificamos el tipo de parámetro para procedimiento de 's' a 'b' (blob)
    $bindResult = $stmt->bind_param("isissbsss", 
        $idUsuario, 
        $fecha, 
        $idClase, 
        $titulo, 
        $objetivo, 
        $null, // Marcador de posición para blob (procedimiento)
        $preguntasJson,
        $materialesJson,
        $reactivosJson
    );

    if (!$bindResult) {
        error_log("Error en bind_param: " . $stmt->error);
        return false;
    }

    // Enviamos los datos del procedimiento como blob
    $stmt->send_long_data(5, $procedimientoJson); // 5 es la posición del parámetro (0-indexed)

    // Ejecución con verificación
    if (!$stmt->execute()) {
        error_log("Error ejecutando consulta: " . $stmt->error);
        $stmt->close();
        return false;
    }

    // Verificación de lo guardado
    $idInsertado = $this->conexion->insert_id;
    $verificacion = $this->conexion->query("SELECT procedimiento FROM tbFichaPractica WHERE id_ficha = $idInsertado");
    if ($verificacion && $fila = $verificacion->fetch_assoc()) {
        error_log("Valor REALMENTE guardado en BD: " . $fila['procedimiento']);
    }

    $stmt->close();
    return true;
}

    /**
     * Actualiza una ficha de práctica existente en la base de datos.
     * @param int $idFicha El ID de la ficha a actualizar.
     * @param int $idUsuario El ID del usuario que actualiza la ficha.
     * @param string $fecha La fecha de la ficha.
     * @param int $idClase El ID de la clase asociada.
     * @param string $titulo El título de la ficha.
     * @param string $objetivo El objetivo de la práctica.
     * @param array $procedimiento Un array de pasos (se guardará como JSON).
     * @param array $preguntas Un array de preguntas (se guardará como JSON).
     * @param array $materiales Un array de materiales (se guardará como JSON).
     * @param array $reactivos Un array de reactivos (se guardará como JSON).
     * @return bool True si la actualización fue exitosa, false de lo contrario.
     */
    public function actualizarFichaPractica($idFicha, $idUsuario, $fecha, $idClase, $titulo, $objetivo, $procedimiento, $preguntas, $materiales, $reactivos) {
    $sql = "UPDATE tbFichaPractica
            SET id_usuario = ?, fecha = ?, id_clase = ?, titulo = ?, objetivo = ?, procedimiento = ?, preguntas = ?, materiales = ?, reactivos = ?
            WHERE id_ficha = ?";
    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) {
        error_log("Error preparando actualizarFichaPractica: " . $this->conexion->error);
        return false;
    }

    // Validación y codificación JSON
    if (!is_array($procedimiento)) {
        error_log("Error: procedimiento debe ser array. Valor recibido: " . print_r($procedimiento, true));
        $procedimiento = [""];
    }
    
    try {
        $procedimientoJson = json_encode($procedimiento, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $preguntasJson = json_encode($preguntas, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $materialesJson = json_encode($materiales, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $reactivosJson = json_encode($reactivos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (Exception $e) {
        error_log("Error codificando JSON: " . $e->getMessage());
        return false;
    }

    // SOLUCIÓN: Usar el mismo enfoque que en guardarFichaPractica
    $null = null; // Variable auxiliar para bind_param
    
    // Cambiamos el tipo de parámetro para procedimiento de 's' a 'b' (blob)
    $bindResult = $stmt->bind_param("isissbsssi", 
        $idUsuario, 
        $fecha, 
        $idClase, 
        $titulo, 
        $objetivo, 
        $null, // Marcador de posición para blob (procedimiento)
        $preguntasJson,
        $materialesJson,
        $reactivosJson,
        $idFicha
    );

    if (!$bindResult) {
        error_log("Error en bind_param: " . $stmt->error);
        return false;
    }

    // Enviamos los datos del procedimiento como blob
    $stmt->send_long_data(5, $procedimientoJson); // 5 es la posición del parámetro (0-indexed)

    $result = $stmt->execute();
    if (!$result) {
        error_log("Error ejecutando actualizarFichaPractica: " . $stmt->error);
    } else {
        // Verificación de lo actualizado
        $verificacion = $this->conexion->query("SELECT procedimiento FROM tbFichaPractica WHERE id_ficha = $idFicha");
        if ($verificacion && $fila = $verificacion->fetch_assoc()) {
            error_log("Valor REALMENTE guardado en BD: " . $fila['procedimiento']);
        }
    }
    
    $stmt->close();
    return $result;
}

    // Caso de Uso 010 - Generar fichas de práctica
    // Autor: Camila
    // Fecha: 08/08/25
    // Este requerimiento permite al sistema generar automáticamente fichas de práctica
    // Este metodo permite generar la ruta donde se gurdara el pdf generado de la ficha práctica

    public function guardarRutaPdf($idFicha, $rutaRelativa) {
    $sql = "UPDATE tbFichaPractica SET ruta = ? WHERE id_ficha = ?";
    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        error_log("Error preparando consulta para guardar ruta: " . $this->conexion->error);
        return false;
    }

    $stmt->bind_param("si", $rutaRelativa, $idFicha);

    if (!$stmt->execute()) {
        error_log("Error ejecutando UPDATE de ruta: " . $stmt->error);
        return false;
    }

    $stmt->close();
    return true;
}
}