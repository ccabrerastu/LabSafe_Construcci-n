<?php
require_once __DIR__ . '/../config/database.php';

class ClaseModel {
    private $conexion;
   

    public function __construct() {
        try {
            $db = new Conexion(); 
            $this->conexion = $db->getConexion();
        } catch (Exception $e) {
            error_log("Error de conexión en MaterialModel: " . $e->getMessage());
            die("Error crítico: No se pudo conectar a la base de datos.");
        }
    }

    public function getAllMaterialesList() {
        $sql = "SELECT
                    m.id_material,
                    m.nombre,
                    tm.descripcion AS tipo, 
                    m.cantidad_stock,
                    m.descripcion
                   
                FROM tbMateriales m
                LEFT JOIN tbTipoMaterial tm ON m.id_tipo_material = tm.idtipo 
                ORDER BY m.nombre ASC";

        $resultado = $this->conexion->query($sql);

        if (!$resultado) {
            error_log("Error ejecutando getAllMaterialesList: (" . $this->conexion->errno . ") " . $this->conexion->error);
            return [];
        }

        $materiales = $resultado->fetch_all(MYSQLI_ASSOC);
        $resultado->free();
        return $materiales;
    }
   public function registrarClase($docente, $fecha, $horaInicio, $horaFin, $laboratorio, $idCurso, $justificacion) {
    $stmt = $this->conexion->prepare("INSERT INTO tbClase (id_usuario, fecha_clase, hora_inicio, hora_fin, id_laboratorio, idcurso, justificacion) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $docente, $fecha, $horaInicio, $horaFin,$laboratorio,$idCurso, $justificacion);
        
        if (!$stmt->execute()) {
            error_log("Error al registrar clase: " . $stmt->error);
            return false;
        }

        return $this->conexion->insert_id;
    }

   
    public function registrarMaterialesClase($idClase, $materiales) {
        $stmt = $this->conexion->prepare("INSERT INTO tbClaseMaterial (id_clase, id_material, cantidad_usada) VALUES (?, ?, ?)");
        foreach ($materiales as $idMaterial => $cantidad) {
            if ($cantidad > 0) {
                $stmt->bind_param("iid", $idClase, $idMaterial, $cantidad);
                if (!$stmt->execute()) {
                    error_log("Error al insertar material en clase: " . $stmt->error);
                }
            }
        }
        $stmt->close();
    }
    public function registrarReactivosClase($idClase, $reactivos) {
    $stmt = $this->conexion->prepare("INSERT INTO tbClaseReactivo (id_clase, id_reactivo, cantidad_usada) VALUES (?, ?, ?)");
    foreach ($reactivos as $idReactivo => $cantidad) {
        if ($cantidad > 0) {
            $stmt->bind_param("iid", $idClase, $idReactivo, $cantidad);
            if (!$stmt->execute()) {
                error_log("Error al insertar reactivo en clase: " . $stmt->error);
            }
        }
    }
    $stmt->close();
}
public function esFiscalizado($idReactivo): bool {
    $sql = "SELECT es_fiscalizado FROM tbReactivo WHERE id_reactivo = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $idReactivo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $row = $resultado->fetch_assoc();

    return $row && isset($row['es_fiscalizado']) && $row['es_fiscalizado'] == 1;
}
public function registrarSolicitudFiscalizado($idClase, $idReactivo, $cantidad, $idUsuario) {
    $sql = "INSERT INTO tbSolicitudesFiscalizados 
            (id_clase, id_reactivo, id_usuario, cantidad_solicitada, estado, fecha_solicitud)
            VALUES (?, ?, ?, ?, 'Pendiente', NOW())";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("iiid", $idClase, $idReactivo, $idUsuario, $cantidad);

    if (!$stmt->execute()) {
        error_log("Error al registrar solicitud de reactivo fiscalizado: " . $stmt->error);
    }

    $stmt->close();
}
public function obtenerNombreReactivo($idReactivo) {
    $sql = "SELECT nombre FROM tbReactivo WHERE id_reactivo = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $idReactivo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $row = $resultado->fetch_assoc();
    $stmt->close();

    return $row ? $row['nombre'] : "Reactivo #$idReactivo";
}
public function obtenerClasesPorUsuario($idUsuario) {
    $stmt = $this->conexion->prepare("SELECT * FROM tbClase WHERE id_usuario = ?");
    $stmt->bind_param("s", $idUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}
public function obtenerSolicitudesPorUsuario($idUsuario) {
    $stmt = $this->conexion->prepare("SELECT
                sf.id_solicitud,
                sf.estado,
                c.idclase,
                l.numero,
                r.nombre,
                c.fecha_clase,
                c.hora_inicio,
                c.hora_fin,
                c.idcurso,
                c.justificacion,
                cu.nombre_curso,
                sf.cantidad_solicitada
            FROM
                tbSolicitudesFiscalizados sf
            JOIN tbClase c ON sf.id_clase = c.idclase
            JOIN tbLaboratorio l ON c.id_laboratorio = l.id
            JOIN tbReactivo r ON sf.id_reactivo = r.id_reactivo
            JOIN tbCurso cu ON c.idcurso = cu.idcurso
            WHERE
                sf.id_usuario = ?
            GROUP BY
                sf.id_clase, sf.id_solicitud
            ORDER BY
                c.fecha_clase DESC");
    $stmt->bind_param("s", $idUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}
public function obtenerConteoSolicitudesPorEstado($idUsuario) {
        $query = "
            SELECT estado, COUNT(*) AS total
            FROM (
                SELECT DISTINCT id_clase, estado
                FROM tbSolicitudesFiscalizados
                WHERE id_usuario = ?
            ) AS clases_unicas
            GROUP BY estado;
        ";

    $stmt = $this->conexion->prepare($query);
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    
    $resultado = $stmt->get_result();
    $datos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila;
    }

    $stmt->close();
    return $datos;
}
public function obtenerSolicitudes() {
    $stmt = $this->conexion->prepare("SELECT
    sf.id_solicitud,
    sf.estado,
    sf.id_usuario,
    sf.fecha_solicitud,
    c.fecha_clase AS fecha_uso,
    CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario,
    c.idclase,
    l.numero,
    r.nombre AS nombre_reactivo,
    r.id_reactivo,
    sf.cantidad_solicitada,
    r.es_fiscalizado,
    c.hora_inicio,
    c.hora_fin,
    c.idcurso,
    c.justificacion,
    cu.nombre_curso
FROM tbSolicitudesFiscalizados sf
JOIN tbClase c ON sf.id_clase = c.idclase
JOIN tbLaboratorio l ON c.id_laboratorio = l.id
JOIN tbReactivo r ON sf.id_reactivo = r.id_reactivo
JOIN tbCurso cu ON c.idcurso = cu.idcurso
JOIN tbUsuario u ON sf.id_usuario = u.idusuario");
    
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}


public function actualizarEstadoSolicitud2($idSolicitud, $idUsuario, $estado, $nota) {
    $stmt = $this->conexion->prepare("UPDATE tbSolicitudesFiscalizados SET estado = ?, nota = ?, id_usuario_decision = ? WHERE id_solicitud = ?");
    
    if (!$stmt) {
        die("Error en prepare: " . $this->conexion->error);
    }

    $stmt->bind_param("ssii", $estado, $nota, $idUsuario, $idSolicitud);

    if (!$stmt->execute()) {
        die("Error en execute: " . $stmt->error);
    }

    $filasAfectadas = $stmt->affected_rows;
    $stmt->close();

    return $filasAfectadas > 0;
}
public function obtenerClasesConDetalle($idUsuario, $semanaOffset = 0) {
    // 📆 Calcular inicio (lunes) y fin (viernes) de la semana según offset
    $lunesSemana = strtotime("monday this week +{$semanaOffset} week");
    $inicioSemana = date('Y-m-d', $lunesSemana);
    $finSemana = date('Y-m-d', strtotime('+4 days', $lunesSemana)); // solo lunes a viernes

    $sql = "SELECT 
                c.idclase,
                c.fecha_clase,
                c.hora_inicio,
                c.hora_fin,
                u.nombre AS nombre_docente,
                u.apellido AS apellido_docente,
                l.numero AS laboratorio,
                cu.nombre_curso,
                fp.ruta as ruta_pdf
            FROM tbClase c
            JOIN tbUsuario u ON c.id_usuario = u.idusuario
            LEFT JOIN tbFichaPractica fp ON c.idclase = fp.id_clase
            JOIN tbLaboratorio l ON c.id_laboratorio = l.id
            JOIN tbCurso cu ON c.idcurso = cu.idcurso
            WHERE c.fecha_clase BETWEEN ? AND ?
              AND c.id_usuario = ?
            ORDER BY c.fecha_clase ASC";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) {
        error_log("Error en prepare: " . $this->conexion->error);
        return [];
    }

    $stmt->bind_param("ssi", $inicioSemana, $finSemana, $idUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $clases = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $clases;
}
public function estaLaboratorioOcupado($fecha, $horaInicio, $horaFin, $laboratorio) {
    $sql = "SELECT COUNT(*) as total
        FROM tbClase
        WHERE fecha_clase = ?
        AND id_laboratorio = ?
        AND (
            (hora_inicio < ? AND hora_fin > ?)
            OR (hora_inicio < ? AND hora_fin > ?)
            OR (hora_inicio >= ? AND hora_fin <= ?)
        )";

    // Preparar sentencia
    if ($stmt = $this->conexion->prepare($sql)) {
        $stmt->bind_param(
            "sissssss",
            $fecha,
            $laboratorio,
            $horaFin,
            $horaInicio,
            $horaInicio,
            $horaFin,
            $horaInicio,
            $horaFin
        );

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return isset($row['total']) && $row['total'] > 0;
        } else {
            error_log("Error al ejecutar consulta: " . $stmt->error);
            $stmt->close();
            return false;
        }
    } else {
        error_log("Error al preparar la consulta: " . $this->conexion->error);
        return false;
    }
}
/**
 * Rq Funcional: Gestionar solicitudes
 * Autor: Iván
 * Fecha: 08/08/2025
 * Descripción: Este metodo permite consultar y obtener las solicitudes hechas
 * por los usuarios docentes
 */

public function obtenerSolicitudesPorClase($idClase)
{
    $stmt = $this->conexion->prepare("SELECT id_reactivo, cantidad_solicitada FROM tbSolicitudesFiscalizados WHERE id_clase = ? AND estado = 'Aceptada'");
    $stmt->bind_param("i", $idClase);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC); 
}
public function obtenerSolicitudPorId($idSolicitud)
{
    $stmt = $this->conexion->prepare("SELECT id_clase, id_reactivo, estado, cantidad_solicitada FROM tbSolicitudesFiscalizados WHERE id_solicitud = ?");
    $stmt->bind_param("i", $idSolicitud);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc();
}

public function registrarReactivoEnClase($idClase, $idReactivo, $cantidad)
{
    $stmt = $this->conexion->prepare("INSERT INTO tbClaseReactivo (id_clase, id_reactivo, cantidad_usada) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $idClase, $idReactivo, $cantidad);
    return $stmt->execute();
}
public function actualizarEstadoSolicitudesPorClase($idClase, $nuevoEstado)
{
    $sql = "UPDATE tbSolicitudesFiscalizados SET estado = ? WHERE id_clase = ?";
    $stmt = $this->conexion->prepare($sql);
    return $stmt->execute([$nuevoEstado, $idClase]);
}
public function obtenerClasesPorSemana($fechaInicio, $fechaFin) {
    $sql = "SELECT 
                c.idclase,
                c.fecha_clase,
                c.hora_inicio,
                c.hora_fin,
                u.nombre AS nombre_docente,
                u.apellido AS apellido_docente,
                l.numero AS laboratorio,
                cu.nombre_curso,
                 fp.ruta AS ruta_pdf
            FROM tbClase c
            JOIN tbUsuario u ON c.id_usuario = u.idusuario
            JOIN tbLaboratorio l ON c.id_laboratorio = l.id
            LEFT JOIN tbFichaPractica fp ON c.idclase = fp.id_clase
            JOIN tbCurso cu ON c.idcurso = cu.idcurso
            WHERE c.fecha_clase BETWEEN ? AND ?
            ORDER BY c.fecha_clase ASC";

    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("ss", $fechaInicio, $fechaFin);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}
public function obtenerClasesConFichaYLaboratorio() {
        $sql = "SELECT 
                    c.justificacion AS titulo_clase,
                    cu.nombre_curso AS nombre_curso,
                    CONCAT(u.nombre, ' ', u.apellido) AS nombre_docente,
                    c.fecha_clase AS fecha_clase,
                    l.numero AS nombre_laboratorio,
                    f.ruta AS ruta_pdf
                FROM tbClase c
                INNER JOIN tbUsuario u ON c.id_usuario = u.idusuario
                INNER JOIN tbCurso cu ON c.idcurso = cu.idcurso
                LEFT JOIN tbFichaPractica f ON c.idclase = f.id_clase -- CAMBIADO A LEFT JOIN
                INNER JOIN tbLaboratorio l ON c.id_laboratorio = l.id
                ORDER BY c.fecha_clase ASC;";

        $resultado = $this->conexion->query($sql);
        $clases = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $clases[] = $fila;
            }
        }

        return $clases;
    }
} 
?>
