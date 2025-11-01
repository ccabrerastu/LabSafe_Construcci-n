<?php
$baseUrl = $baseUrl ?? "/";
$nombreUsuario = $nombreUsuario ?? 'Admin';
$reporteActual = $reporteActual ?? ['titulo' => '', 'columnas' => [], 'datos' => []];
$tiposDeReporte = $tiposDeReporte ?? [];
$tipoSeleccionado = $tipoSeleccionado ?? 'reactivos_fiscalizados_mes';
$fechaInicioSeleccionada = $fechaInicioSeleccionada ?? date('Y-m-01');
$fechaFinSeleccionada = $fechaFinSeleccionada ?? date('Y-m-t');
?>

<?php include 'partials/header.php'; ?>

<main class="px-4 py-8 md:px-10 lg:px-20">
    <h1 class="text-3xl font-bold text-center text-blue-900 mb-8 flex items-center justify-center gap-3">
        <i class="fas fa-chart-line text-blue-700"></i> Generación de Reportes
    </h1>

    <!-- Formulario Filtros -->
    <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-lg max-w-6xl mx-auto mb-8">
        <form action="index.php?c=Reporte&a=index" method="post" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="tipo_reporte" class="block mb-1 text-sm font-semibold text-gray-700">Tipo de Reporte:</label>
                <select name="tipo_reporte" id="tipo_reporte"
                        class="w-full border border-gray-300 rounded px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <?php foreach ($tiposDeReporte as $key => $value): ?>
                        <option value="<?= $key ?>" <?= $tipoSeleccionado == $key ? 'selected' : '' ?>>
                            <?= htmlspecialchars($value) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="fecha_inicio" class="block mb-1 text-sm font-semibold text-gray-700">Fecha Inicio:</label>
                <input type="date" name="fecha_inicio" id="fecha_inicio"
                       value="<?= $fechaInicioSeleccionada ?>"
                       class="w-full border border-gray-300 rounded px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label for="fecha_fin" class="block mb-1 text-sm font-semibold text-gray-700">Fecha Fin:</label>
                <input type="date" name="fecha_fin" id="fecha_fin"
                       value="<?= $fechaFinSeleccionada ?>"
                       class="w-full border border-gray-300 rounded px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="md:col-span-3 text-right pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-6 py-2 rounded shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Contenido del Reporte -->
    <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-md max-w-6xl mx-auto">
        <?php if (!empty($reporteActual) && !empty($reporteActual['datos'])): ?>
            <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                <h2 class="text-xl font-semibold text-gray-800 w-full text-center">
                    <?= htmlspecialchars($reporteActual['titulo']) ?>
                </h2>

                <div class="flex flex-wrap justify-center gap-3 w-full">
                    <?php
                    $downloadParams = http_build_query([
                        'tipo' => $tipoSeleccionado,
                        'fecha_inicio' => $fechaInicioSeleccionada,
                        'fecha_fin' => $fechaFinSeleccionada
                    ]);
                    ?>
                    <a href="index.php?c=Reporte&a=descargarCSV&<?= $downloadParams ?>"
                       class="bg-green-600 hover:bg-green-700 text-white font-semibold text-sm px-4 py-2 rounded inline-flex items-center gap-2 shadow">
                        <i class="fas fa-file-csv"></i> CSV
                    </a>
                    <a href="index.php?c=Reporte&a=descargarPDF&<?= $downloadParams ?>"
                       class="bg-red-600 hover:bg-red-700 text-white font-semibold text-sm px-4 py-2 rounded inline-flex items-center gap-2 shadow">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                </div>
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto border rounded-lg shadow-inner">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                        <tr>
                            <?php foreach ($reporteActual['columnas'] as $col): ?>
                                <th class="px-6 py-3"><?= htmlspecialchars($col) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reporteActual['datos'] as $i => $fila): ?>
                            <tr class="<?= $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' ?> hover:bg-blue-50 transition">
                                <?php foreach ($fila as $celda): ?>
                                    <td class="px-6 py-3 whitespace-nowrap"><?= htmlspecialchars($celda) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center text-gray-500 py-12">
                <i class="fas fa-info-circle text-4xl mb-4 text-gray-400"></i>
                <p class="text-lg">No hay datos disponibles para los filtros seleccionados.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'partials/footer.php'; ?>
