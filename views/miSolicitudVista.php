<?php
$baseUrl = "/";
/**
 * Rq Funcional: Gestionar solicitudes
 * Autor: Iván
 * Fecha: 08/08/2025
 * Descripción: Este requerimiento permite al usuario ver el estado de sus solicitudes. 
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nombreUsuario = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Admin';
$agrupadas = [];

// Agrupar solicitudes por clase
foreach ($solicitudes as $s) {
    $id = $s['idclase'];
    if (!isset($agrupadas[$id])) {
        $agrupadas[$id] = $s;
        $agrupadas[$id]['reactivos'] = [[
            'nombre_reactivo' => $s['nombre'],
            'cantidad_solicitada' => $s['cantidad_solicitada']
        ]];
    } else {
        $agrupadas[$id]['reactivos'][] = [
            'nombre_reactivo' => $s['nombre'],
            'cantidad_solicitada' => $s['cantidad_solicitada']
        ];
    }
}

include 'partials/header2.php';
?>

<!-- Título de la página -->
<h1 class="text-3xl font-extrabold text-center text-indigo-700 mb-10">📋 Estado de Mis Solicitudes</h1>
<div class="flex justify-end mb-6">
    <button
        onclick="mostrarGrafico()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition-all duration-200"
    >
        📊 Ver gráfico de estados
    </button>
</div>
   
<!-- Tabla de solicitudes -->
<div class="overflow-x-auto bg-white rounded-2xl shadow-lg ring-1 ring-gray-200">
    <table class="min-w-full text-sm text-gray-800">
        <thead class="bg-gradient-to-r from-indigo-200 to-pink-200 text-gray-900 text-xs uppercase">
            <tr>
                <?php
                $encabezados = ['Fecha', 'Hora Inicio', 'Hora Fin', 'Laboratorio', 'Curso', 'Reactivos', 'Justificación', 'Estado', 'Registro'];
                foreach ($encabezados as $e) {
                    echo "<th class='px-6 py-4 text-left font-semibold tracking-wider'>{$e}</th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($agrupadas)): ?>
                <?php foreach (array_values($agrupadas) as $index => $solicitud): ?>
                    <tr class="<?= $index % 2 === 0 ? 'bg-white' : 'bg-indigo-50' ?> hover:bg-indigo-100 transition">
                        <!-- Fecha y horas -->
                        <td class="px-6 py-4 font-medium"><?= htmlspecialchars($solicitud['fecha_clase']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['hora_inicio']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['hora_fin']) ?></td>

                        <!-- Laboratorio y curso -->
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['numero']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['nombre_curso']) ?></td>

                        <!-- Reactivos -->
                        <td class="px-6 py-4 space-y-1">
                            <?php foreach ($solicitud['reactivos'] as $reactivo): ?>
                                <span class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-900 px-2 py-1 rounded-full text-xs font-medium">
                                    <?= htmlspecialchars($reactivo['nombre_reactivo']) ?> (<?= htmlspecialchars($reactivo['cantidad_solicitada']) ?>)
                                    <span class="text-red-600 font-bold" title="Reactivo Fiscalizado">*</span>
                                </span><br>
                            <?php endforeach; ?>
                        </td>

                        <!-- Justificación -->
                        <td class="px-6 py-4 text-gray-700 text-sm truncate" title="<?= htmlspecialchars($solicitud['justificacion']) ?>">
                            <?= htmlspecialchars($solicitud['justificacion']) ?>
                        </td>

                        <!-- Estado -->
                        <td class="px-6 py-4 font-bold">
                            <?php
                            $estadoLower = strtolower($solicitud['estado']);
                            $estilos = [
                                'aceptado' => 'text-green-600 bg-green-100',
                                'aceptada' => 'text-green-600 bg-green-100',
                                'rechazado' => 'text-red-600 bg-red-100',
                                'registrado' => 'text-gray-700 bg-gray-100',
                                'default' => 'text-yellow-600 bg-yellow-100'
                            ];
                            $clase = $estilos[$estadoLower] ?? $estilos['default'];
                            echo "<span class='{$clase} px-2 py-1 rounded-full text-xs'>" . htmlspecialchars($solicitud['estado']) . "</span>";
                            ?>
                        </td>

                        <!-- Botón de registro -->
                        <td class="px-6 py-4">
                            <?php if (in_array($estadoLower, ['aceptado', 'aceptada'])): ?>
                                <button 
                                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full text-xs shadow-md transition duration-300 ease-in-out"
                                    onclick="registrarClase(<?= htmlspecialchars(json_encode($solicitud['id_solicitud'])) ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Registrar
                                </button>
                            <?php else: ?>
                                <button 
                                    class="flex items-center gap-2 bg-gray-300 text-white font-semibold py-2 px-4 rounded-full text-xs shadow-inner cursor-not-allowed"
                                    disabled
                                    title="Solo disponible si la solicitud fue aceptada">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Registrar
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                        No hay solicitudes registradas.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<br>
<br>
<div id="modalGrafico" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-2xl shadow-lg w-[90%] max-w-3xl p-6 relative">
        <!-- Botón cerrar -->
        <button onclick="cerrarGrafico()" class="absolute top-3 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">
            &times;
        </button>
        <h2 class="text-xl font-bold text-center text-indigo-700 mb-4">Resumen de Solicitudes por Estado</h2>
        <div id="graficoEstados" class="w-full h-[400px]"></div>
    </div>
</div>

<!-- Scripts -->
<body class="w-full min-h-screen flex flex-col">
<?php include 'partials/footer.php'; ?>

<script>
function registrarClase(idSolicitud) {
    if (!confirm("¿Estás seguro de registrar los reactivos para esta clase?")) return;

    fetch("index.php?c=Clase&a=registrarReactivoSolicitudAceptada", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({ id_solicitud: idSolicitud })
    })
    .then(async res => {
        const text = await res.text();
        console.log("Respuesta cruda del servidor:", text);
        try {
            const data = JSON.parse(text);
            if (data.success) {
                alert("¡Reactivo registrado exitosamente!");
                location.reload();
            } else {
                alert("Error: " + (data.error || "No se pudo registrar."));
            }
        } catch (e) {
            console.error("Respuesta no es JSON válida:", e);
            alert("Error inesperado: El servidor no devolvió JSON válido:\n" + text);
        }
    })
    .catch(error => {
        console.error("❌ Error en la solicitud:", error);
        alert("Ocurrió un error: " + error.message);
    });
}
</script>

<!-- Highcharts -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script>
function mostrarGrafico() {
    document.getElementById("modalGrafico").classList.remove("hidden");
    renderizarGrafico(); // Llama a la función solo al abrir
}

function cerrarGrafico() {
    document.getElementById("modalGrafico").classList.add("hidden");
}

// Lógica para renderizar el gráfico
function renderizarGrafico() {
    const dataEstados = <?php echo json_encode($conteoEstados); ?>;
    const estados = ["Pendiente", "Aceptada", "Registrado", "Rechazado"];
    const colores = ['#f7a35c', '#90ed7d', '#7cb5ec', '#f15c80'];

    const conteos = estados.map(estado => {
        const item = dataEstados.find(i => i.estado.toLowerCase() === estado.toLowerCase());
        return item ? parseInt(item.total) : 0;
    });

    Highcharts.chart('graficoEstados', {
        chart: {
            type: 'column',
            backgroundColor: 'transparent',
            style: { fontFamily: 'Segoe UI, sans-serif' }
        },
        title: { text: '', align: 'center' },
        xAxis: {
            categories: estados,
            title: { text: 'Estado' },
            labels: { style: { fontSize: '14px' } }
        },
        yAxis: {
            min: 0,
            title: { text: 'Cantidad de Solicitudes' },
            labels: { style: { fontSize: '14px' } }
        },
        tooltip: {
            backgroundColor: '#fff',
            borderColor: '#ccc',
            borderRadius: 10,
            style: { fontSize: '14px' },
            formatter: function () {
                return `<b>${this.x}</b>: ${this.y} solicitud(es)`;
            }
        },
        plotOptions: {
            column: {
                borderRadius: 6,
                dataLabels: {
                    enabled: true,
                    style: { fontWeight: 'bold', fontSize: '13px' }
                }
            }
        },
        series: [{
            name: 'Solicitudes',
            data: conteos,
            colorByPoint: true
        }],
        colors: colores,
        credits: { enabled: false }
    });
}
</script>
</body>
