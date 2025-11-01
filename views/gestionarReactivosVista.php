<!-- Rq funcional 4, gestionar reactivos , Camila, 08/08/25-->
 <!--Esta vista se mostrará  si el  admin elige la opción de gestionar reactivos-->
  <!--se visualizará un listado de reactivos-->
<?php
// Iniciar sesión (este bloque debe ir al principio del archivo SIEMPRE)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($baseUrl)) $baseUrl = "/";
if (!isset($reactivos)) $reactivos = [];

$totalReactivos = count($reactivos);
$porPagina = 8; // puedes ajustar el número aquí
$totalPaginas = ceil($totalReactivos / $porPagina);
$paginaActual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$inicio = ($paginaActual - 1) * $porPagina;
$reactivosPaginados = array_slice($reactivos, $inicio, $porPagina);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Gestionar Reactivos - LABSAFE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

<?php include "partials/header.php"; ?>

<main class="p-4 md:p-8 flex-grow">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Lista de Reactivos:</h1>

    <!-- Botones -->
    <div class="flex flex-wrap gap-4 mb-6">
        <a href="<?php echo $baseUrl; ?>index.php?c=Reactivo&a=create"
           class="inline-flex items-center bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>Agregar Reactivo
        </a>
        <a href="<?php echo $baseUrl; ?>assets/docs/PROTOCOLO1.pdf" target="_blank"
           class="inline-flex items-center bg-green-600 text-white font-semibold py-2 px-4 rounded hover:bg-green-700 transition">
            <i class="fas fa-file-pdf mr-2"></i>Protocolo de Uso de Laboratorio
        </a>
    </div>

    <!-- Filtro -->
    <form method="GET" action="<?php echo $baseUrl; ?>index.php" class="flex justify-end mb-6">
        <input type="hidden" name="c" value="Reactivo">
        <input type="hidden" name="a" value="index">
        <label for="filtro" class="text-sm font-medium text-gray-700 mr-2">Filtrar por tipo:</label>
        <select name="filtro" id="filtro" onchange="this.form.submit()"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:ring-blue-500">
            <option value="">Todos</option>
            <option value="1" <?php echo (isset($_GET['filtro']) && $_GET['filtro'] === '1') ? 'selected' : ''; ?>>Fiscalizados</option>
            <option value="0" <?php echo (isset($_GET['filtro']) && $_GET['filtro'] === '0') ? 'selected' : ''; ?>>No Fiscalizados</option>
        </select>
    </form>

    <!-- Tabla -->
    <div class="overflow-x-auto shadow-xl rounded-xl bg-white ring-1 ring-gray-200">
        <table class="min-w-full text-sm text-left text-gray-800">
            <thead class="text-xs text-gray-700 uppercase bg-blue-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4">Nombre</th>
                    <th class="px-6 py-4">Fórmula</th>
                    <th class="px-6 py-4">Cantidad</th>
                    <th class="px-6 py-4">Laboratorio</th>
                    <th class="px-6 py-4">F. Vencimiento</th>
                    <th class="px-6 py-4">Fiscalizado</th>
                    <th class="px-6 py-4">NFPA</th>
                    <th class="px-6 py-4">Ficha Técnica</th>
                    <th class="px-6 py-4">Ficha Seguridad</th>
                    <th class="px-6 py-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reactivosPaginados)): ?>
                    <?php foreach ($reactivosPaginados as $reactivo): ?>
                        <?php
                            $id = $reactivo['id_reactivo'] ?? null;
                            $nombre = $reactivo['nombre'] ?? 'N/A';
                            $formula = $reactivo['formula_quimica'] ?? 'N/A';
                            $unidad = $reactivo['nombre_unidad'] ?? 'unidades';
                            $cantidad = is_numeric($reactivo['cantidad']) ? intval($reactivo['cantidad']) . ' ' . $unidad : 'N/A';
                            $idlab = $reactivo['id_lab'] ?? 'N/A';
                            if ($idlab==1){
                                $lab='R-202';
                            } elseif ($idlab == 2) {
                                $lab = 'Q-106';
                            } else {
                                $lab = 'Desconocido';
                            }

                            $idlab = $reactivo['id_lab'] ?? 'N/A';
                            if ($idlab==1){
                                $lab='R-202';
                            } elseif ($idlab == 2) {
                                $lab = 'Q-106';
                            } else {
                                $lab = 'Desconocido';
                            }

                            $vencimiento = !empty($reactivo['fecha_vencimiento']) ? date('d/m/Y', strtotime($reactivo['fecha_vencimiento'])) : 'N/A';
                            $fiscalizado = ($reactivo['es_fiscalizado'] ?? 0) ? 'Sí' : 'No';
                            $rawNormanfpa = $reactivo['normanfpa'] ?? '';
                            // Eliminar cualquier ~/ y barras iniciales
                            $cleanedNormanfpa = str_replace('~/', '', $rawNormanfpa);
                            $cleanedNormanfpa = ltrim($cleanedNormanfpa, '/'); // Elimina barras iniciales extra
                            
                            // La URL completa para mostrar en la etiqueta <img> de la tabla
                            $nfpa_url_for_display = !empty($cleanedNormanfpa) ? $baseUrl . $cleanedNormanfpa : '';
                            $rawNormanfpa = $reactivo['normanfpa'] ?? '';
                            // Eliminar cualquier ~/ y barras iniciales
                            $cleanedNormanfpa = str_replace('~/', '', $rawNormanfpa);
                            $cleanedNormanfpa = ltrim($cleanedNormanfpa, '/'); // Elimina barras iniciales extra
                            
                            // La URL completa para mostrar en la etiqueta <img> de la tabla
                            $nfpa_url_for_display = !empty($cleanedNormanfpa) ? $baseUrl . $cleanedNormanfpa : '';
                            $nfpa = !empty($reactivo['normanfpa']) ? $baseUrl . $reactivo['normanfpa'] : '';
                            $fichaTec = $reactivo['fichatecnica'] ?? '';
                            $fichaSeg = $reactivo['fichaseguridad'] ?? '';
                            $urlEdit = $id ? $baseUrl . "index.php?c=Reactivo&a=edit&id=" . $id : '#';
                            $urlDelete = $id ? $baseUrl . "index.php?c=Reactivo&a=eliminarReactivo&id=" . $id : '#';
                            $urlDelete = $id ? $baseUrl . "index.php?c=Reactivo&a=eliminarReactivo&id=" . $id : '#';
                            $disabled = $id ? '' : 'opacity-50 cursor-not-allowed';
                        ?>
                        <tr class="border-b hover:bg-blue-50 transition <?php echo ($index % 2 === 0) ? 'bg-white' : 'bg-gray-50'; ?>">
                            <td class="px-6 py-3"><?php echo htmlspecialchars($nombre); ?></td>
                            <td class="px-6 py-3"><?php echo htmlspecialchars($formula); ?></td>
                            <td class="px-6 py-3"><?php echo htmlspecialchars($cantidad); ?></td>
                            <td class="px-6 py-3"><?php echo htmlspecialchars($lab); ?></td>
                            <td class="px-6 py-3"><?php echo $vencimiento; ?></td>
                            <td class="px-6 py-3"><span class="<?php echo $fiscalizadoClass; ?>"><?php echo $fiscalizado; ?></span></td>
                            <td class="px-6 py-3">
                                <?php if ($nfpa): ?>
                                    <img src="<?php echo $nfpa; ?>" alt="NFPA" class="w-16 h-16 rounded border object-contain shadow-sm" />
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs italic">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php if ($fichaTec): ?>
                                    <a href="<?php echo $fichaTec; ?>" target="_blank"
                                       class="inline-flex items-center gap-1 text-sm text-white bg-blue-500 hover:bg-blue-600 px-3 py-1.5 rounded shadow">
                                        <i class="fas fa-file-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm italic">No disponible</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php if ($fichaSeg): ?>
                                    <a href="<?php echo $fichaSeg; ?>" target="_blank"
                                       class="inline-flex items-center gap-1 text-sm text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded shadow">
                                        <i class="fas fa-shield-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm italic">No disponible</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-3 text-right">
                    <div class="inline-flex gap-2">
                        <!-- Botón Editar -->
                        <button type="button"
                                class="flex items-center gap-1 text-sm font-medium text-white bg-indigo-500 hover:bg-indigo-600 px-3 py-1.5 rounded shadow <?php echo $disabled; ?>"
                                onclick="abrirModalEditar(
                                    '<?php echo $id; ?>',
                                    '<?php echo htmlspecialchars($nombre); ?>',
                                    '<?php echo htmlspecialchars($formula); ?>',
                                    '<?php echo htmlspecialchars($reactivo['cantidad'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($reactivo['fecha_vencimiento'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($reactivo['id_lab'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($reactivo['es_fiscalizado'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($reactivo['fichatecnica'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($reactivo['fichaseguridad'] ?? ''); ?>',
                                    '<?php echo htmlspecialchars($cleanedNormanfpa); ?>'
                                )">
                            <i class="fas fa-edit"></i>
                        </button>

                        <!-- Botón Eliminar -->
                        <a href="<?php echo $urlDelete; ?>"
                        class="flex items-center gap-1 text-sm font-medium text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded shadow <?php echo $disabled; ?>"
                        onclick="<?php echo $id ? "return confirm('¿Estás seguro de eliminar este reactivo? ID: " . htmlspecialchars($id) . "');" : "return false;"; ?>">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="px-6 py-4 text-center text-gray-500">No hay reactivos disponibles.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
<?php if ($totalPaginas > 1): ?>
    <div class="flex justify-center mt-6">
        <nav class="inline-flex space-x-1 rounded-md" aria-label="Pagination">
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <a href="index.php?c=Reactivo&a=index&pagina=<?php echo $i; ?><?php echo isset($_GET['filtro']) ? '&filtro=' . $_GET['filtro'] : ''; ?>"
                   class="px-3 py-1.5 border border-gray-300 rounded text-sm font-medium <?php echo ($i == $paginaActual) ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </nav>
    </div>
<?php endif; ?>

</main>

<?php include "partials/footer.php"; ?>
</body>
</html>
<div id="modalEditarReactivo" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
<div class="bg-white w-[50%] max-w-6xl max-h-[90vh] overflow-y-auto p-6 rounded shadow-lg relative">
        <h2 class="text-xl font-semibold mb-4">Editar Reactivo</h2>
        <form id="formEditarReactivo" method="POST" action="<?php echo $baseUrl; ?>index.php?c=Reactivo&a=actualizarReactivo" enctype="multipart/form-data ">
            <input type="hidden" name="id_reactivo" id="modal_id_reactivo">
            <div class="mb-4">
                <label for="modal_nombre" class="block font-medium">Nombre:</label>
                <input type="text" name="nombre" id="modal_nombre" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label for="modal_formula" class="block font-medium">Fórmula Química:</label>
                <input type="text" name="formula_quimica" id="modal_formula" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label for="modal_cantidad" class="block font-medium">Cantidad:</label>
                <input type="number" name="cantidad" id="modal_cantidad" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label for="modal_fecha_vencimiento" class="block font-medium">Fecha de Vencimiento:</label>
                    <input type="date" name="fecha_vencimiento" id="modal_fecha_vencimiento" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>

            <div class="mb-2">
                    <label for="modal_id_lab" class="block font-medium mb-1">Laboratorio:</label>
                    <select name="id_lab" id="modal_id_lab" class="w-full border border-gray-300 rounded px-3 py-2" required>
                        <option value="">Seleccione un laboratorio</option>
                        <option value="1">R-202</option>
                        <option value="2">Q-106</option>
                        </select>
                </div>

                <div class="mb-2">
                    <label for="modal_es_fiscalizado" class="block font-medium mb-1">Es Fiscalizado:</label>
                    <select name="es_fiscalizado" id="modal_es_fiscalizado" class="w-full border border-gray-300 rounded px-3 py-2" required>
                        <option value="0">No Fiscalizado</option>
                        <option value="1">Fiscalizado</option>
                    </select>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="ficha_tecnica_ref_modal" class="block font-medium mb-1">Ficha Técnica:</label>
                    <div class="flex gap-2">
                        <input type="text" name="ficha_tecnica_ref_modal" id="ficha_tecnica_ref_modal"
                               class="w-full border border-gray-300 rounded px-3 py-2" placeholder="URL o identificador">
                        <button type="button" id="btnBuscarFichaModal"
                                class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700">Buscar</button>
                    </div>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="ficha_seguridad_ref_modal" class="block font-medium mb-1">Ficha de Seguridad:</label>
                    <div class="flex gap-2">
                        <input type="text" name="ficha_seguridad_ref_modal" id="ficha_seguridad_ref_modal"
                               class="w-full border border-gray-300 rounded px-3 py-2" placeholder="URL o identificador">
                        <button type="button" id="btnBuscarFichaSeguridadModal"
                                class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700">Buscar</button>
                    </div>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="norma_nfpa_img_modal" class="block font-medium mb-1">Nueva Imagen NFPA (opcional):</label>
                    <input type="file" name="norma_nfpa_img_modal" id="norma_nfpa_img_modal" accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2">
                    <p class="text-sm text-gray-600 mt-1">Dejar vacío para mantener la actual.</p>
                    <input type="hidden" name="normanfpa_modal" id="normanfpa_current_modal"> <div id="nfpa_current_display" class="mt-2 text-center">
                        </div>
                </div>





            <div class="mb-2">
                    <label for="modal_id_lab" class="block font-medium mb-1">Laboratorio:</label>
                    <select name="id_lab" id="modal_id_lab" class="w-full border border-gray-300 rounded px-3 py-2" required>
                        <option value="">Seleccione un laboratorio</option>
                        <option value="1">R-202</option>
                        <option value="2">Q-106</option>
                        </select>
                </div>

                <div class="mb-2">
                    <label for="modal_es_fiscalizado" class="block font-medium mb-1">Es Fiscalizado:</label>
                    <select name="es_fiscalizado" id="modal_es_fiscalizado" class="w-full border border-gray-300 rounded px-3 py-2" required>
                        <option value="0">No Fiscalizado</option>
                        <option value="1">Fiscalizado</option>
                    </select>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="ficha_tecnica_ref_modal" class="block font-medium mb-1">Ficha Técnica:</label>
                    <div class="flex gap-2">
                        <input type="text" name="ficha_tecnica_ref_modal" id="ficha_tecnica_ref_modal"
                               class="w-full border border-gray-300 rounded px-3 py-2" placeholder="URL o identificador">
                        <button type="button" id="btnBuscarFichaModal"
                                class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700">Buscar</button>
                    </div>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="ficha_seguridad_ref_modal" class="block font-medium mb-1">Ficha de Seguridad:</label>
                    <div class="flex gap-2">
                        <input type="text" name="ficha_seguridad_ref_modal" id="ficha_seguridad_ref_modal"
                               class="w-full border border-gray-300 rounded px-3 py-2" placeholder="URL o identificador">
                        <button type="button" id="btnBuscarFichaSeguridadModal"
                                class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700">Buscar</button>
                    </div>
                </div>

                <div class="md:col-span-2 mb-2">
                    <label for="norma_nfpa_img_modal" class="block font-medium mb-1">Nueva Imagen NFPA (opcional):</label>
                    <input type="file" name="norma_nfpa_img_modal" id="norma_nfpa_img_modal" accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2">
                    <p class="text-sm text-gray-600 mt-1">Dejar vacío para mantener la actual.</p>
                    <input type="hidden" name="normanfpa_modal" id="normanfpa_current_modal"> <div id="nfpa_current_display" class="mt-2 text-center">
                        </div>
                </div>




            <div class="flex justify-end mt-4">
                <button type="button" onclick="cerrarModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded mr-2">Cancelar</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Guardar</button>
            </div>
        </form>
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700" onclick="cerrarModal()">×</button>
    </div>
</div>

<div id="modalCarrusel" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-11/12 md:w-2/3 p-4 rounded-lg shadow-lg relative">
        <button id="cerrarModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">✖</button>
        <div id="contenedorCarrusel" class="flex flex-col items-center gap-4"></div>
        <div class="flex justify-center items-center gap-4 mt-4">
            <button id="prevFicha" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Anterior</button>
            <button id="seleccionarFicha" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Seleccionar</button>
            <button id="nextFicha" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Siguiente</button>
        </div>
    </div>
</div>

<div id="modalCarrusel2" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-11/12 md:w-2/3 p-4 rounded-lg shadow-lg relative">
        <button id="cerrarModalSeguridad" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">✖</button>
        <div id="contenedorCarrusel2" class="flex flex-col items-center gap-4"></div>
        <div class="flex justify-center items-center gap-4 mt-4">
            <button id="prevFichaSeguridad" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Anterior</button>
            <button id="seleccionarFichaSeguridad" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Seleccionar</button>
            <button id="nextFichaSeguridad" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Siguiente</button>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>



<div id="modalCarrusel" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-11/12 md:w-2/3 p-4 rounded-lg shadow-lg relative">
        <button id="cerrarModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">✖</button>
        <div id="contenedorCarrusel" class="flex flex-col items-center gap-4"></div>
        <div class="flex justify-center items-center gap-4 mt-4">
            <button id="prevFicha" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Anterior</button>
            <button id="seleccionarFicha" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Seleccionar</button>
            <button id="nextFicha" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Siguiente</button>
        </div>
    </div>
</div>

<div id="modalCarrusel2" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-11/12 md:w-2/3 p-4 rounded-lg shadow-lg relative">
        <button id="cerrarModalSeguridad" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">✖</button>
        <div id="contenedorCarrusel2" class="flex flex-col items-center gap-4"></div>
        <div class="flex justify-center items-center gap-4 mt-4">
            <button id="prevFichaSeguridad" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Anterior</button>
            <button id="seleccionarFichaSeguridad" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Seleccionar</button>
            <button id="nextFichaSeguridad" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Siguiente</button>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>


<script>
function abrirModalEditar(
    id, nombre, formula, cantidad, fechaVencimiento,
    idLab, esFiscalizado, fichaTecnica, fichaSeguridad, normaNfpa 
)  {
    document.getElementById('modal_id_reactivo').value = id;
    document.getElementById('modal_nombre').value = nombre;
    document.getElementById('modal_formula').value = formula;
    document.getElementById('modal_cantidad').value = cantidad;
    document.getElementById('modal_fecha_vencimiento').value = fechaVencimiento;

    // Poblar nuevos campos del modal
    document.getElementById('modal_id_lab').value = idLab;
    document.getElementById('modal_es_fiscalizado').value = esFiscalizado;
    document.getElementById('ficha_tecnica_ref_modal').value = fichaTecnica;
    document.getElementById('ficha_seguridad_ref_modal').value = fichaSeguridad;
    document.getElementById('normanfpa_current_modal').value = normaNfpa; // Guardar la ruta actual en un hidden

    // Mostrar imagen NFPA actual
    const nfpaDisplay = document.getElementById('nfpa_current_display');
    if (normaNfpa) {
        nfpaDisplay.innerHTML = `<p class="text-xs text-gray-500 mb-1">Actual:</p><img src="${normaNfpa}" alt="NFPA actual" class="w-24 h-24 object-contain mx-auto border rounded p-1">`;
    } else {
        nfpaDisplay.innerHTML = `<p class="text-xs text-gray-500">Sin imagen NFPA actual.</p>`;
    }


    // Poblar nuevos campos del modal
    document.getElementById('modal_id_lab').value = idLab;
    document.getElementById('modal_es_fiscalizado').value = esFiscalizado;
    document.getElementById('ficha_tecnica_ref_modal').value = fichaTecnica;
    document.getElementById('ficha_seguridad_ref_modal').value = fichaSeguridad;
    document.getElementById('normanfpa_current_modal').value = normaNfpa; // Guardar la ruta actual en un hidden

    // Mostrar imagen NFPA actual
    const nfpaDisplay = document.getElementById('nfpa_current_display');
    if (normaNfpa) {
        nfpaDisplay.innerHTML = `<p class="text-xs text-gray-500 mb-1">Actual:</p><img src="${normaNfpa}" alt="NFPA actual" class="w-24 h-24 object-contain mx-auto border rounded p-1">`;
    } else {
        nfpaDisplay.innerHTML = `<p class="text-xs text-gray-500">Sin imagen NFPA actual.</p>`;
    }

    document.getElementById('modalEditarReactivo').classList.remove('hidden');
    document.getElementById('modalEditarReactivo').classList.add('flex');
}

function cerrarModal() {
    document.getElementById('modalEditarReactivo').classList.remove('flex');
    document.getElementById('modalEditarReactivo').classList.add('hidden');
}

// Función global fetchWithFallbacks (copia la que ya tienes en agregarReactivoVista.php)
async function fetchWithFallbacks(url) {
    try {
        const response = await fetch(url, {
            method: 'GET',
            mode: 'cors',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
        });
        if (response.ok) return response;
    } catch (e) { console.log("Estrategia 1 falló:", e); }

    try {
        const proxyUrl = `https://api.allorigins.win/get?url=${encodeURIComponent(url)}`;
        const response = await fetch(proxyUrl);
        if (response.ok) {
            const data = await response.json();
            return new Response(data.contents, {
                status: 200,
                headers: { 'Content-Type': 'application/json' }
            });
        }
    } catch (e) { console.log("Estrategia 2 falló:", e); }

    throw new Error("Todas las estrategias de conexión fallaron");
}

// Lógica de mostrarResultadosPDF (asumiendo que funciona con #pdf-canvas, etc.)
// Revisa si necesitas pasar un urlInput diferente si el modal usa un input distinto
async function mostrarResultadosPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFicha').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFicha').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFicha').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}


// Lógica de mostrarResultadosSeguridadPDF
async function mostrarResultadosSeguridadPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas2" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas2');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFichaSeguridad').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}

// ... (mostrarError y testAPI también son globales) ...

// --- Event Listeners para los botones de búsqueda dentro del modal de edición ---
document.getElementById('btnBuscarFichaModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value;
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalFicha = document.getElementById('modalCarrusel');
    const contenedorFicha = document.getElementById('contenedorCarrusel');
    const urlInputFicha = document.getElementById('ficha_tecnica_ref_modal');

    modalFicha.classList.remove('hidden');
    contenedorFicha.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas técnicas...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5000/buscar_ficha?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorFicha.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas técnicas.</div>';
            return;
        }

        await mostrarResultadosPDF(data.resultados, contenedorFicha, urlInputFicha, modalFicha);
    } catch (error) {
        console.error('Error al buscar ficha técnica:', error);
        contenedorFicha.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

document.getElementById('btnBuscarFichaSeguridadModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value; // Usar el nombre del reactivo del modal
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalSeguridad = document.getElementById('modalCarrusel2');
    const contenedorSeguridad = document.getElementById('contenedorCarrusel2');
    const urlInputSeguridad = document.getElementById('ficha_seguridad_ref_modal'); // Input del modal de edición

    modalSeguridad.classList.remove('hidden');
    contenedorSeguridad.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas de seguridad...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5050/buscar_ficha_seguridad?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorSeguridad.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas de seguridad.</div>';
            return;
        }

        await mostrarResultadosSeguridadPDF(data.resultados, contenedorSeguridad, urlInputSeguridad, modalSeguridad);

    } catch (error) {
        console.error('Error al buscar ficha de seguridad en modal:', error);
        // Puedes agregar una función mostrarError si no está ya para este caso
        contenedorSeguridad.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

// Asegúrate de que las funciones cerrarModal() y cerrarModalSeguridad() también estén definidas globalmente
// o adaptadas para cerrar los modales correspondientes.
document.getElementById('cerrarModal').addEventListener('click', () => {
    document.getElementById('modalCarrusel').classList.add('hidden');
});

// Cerrar modal de Ficha de Seguridad
document.getElementById('cerrarModalSeguridad').addEventListener('click', () => {
    document.getElementById('modalCarrusel2').classList.add('hidden');
});

// También puedes cerrar los modales haciendo clic fuera del contenido
document.querySelectorAll('#modalCarrusel, #modalCarrusel2').forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});




// Función global fetchWithFallbacks (copia la que ya tienes en agregarReactivoVista.php)
async function fetchWithFallbacks(url) {
    try {
        const response = await fetch(url, {
            method: 'GET',
            mode: 'cors',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
        });
        if (response.ok) return response;
    } catch (e) { console.log("Estrategia 1 falló:", e); }

    try {
        const proxyUrl = `https://api.allorigins.win/get?url=${encodeURIComponent(url)}`;
        const response = await fetch(proxyUrl);
        if (response.ok) {
            const data = await response.json();
            return new Response(data.contents, {
                status: 200,
                headers: { 'Content-Type': 'application/json' }
            });
        }
    } catch (e) { console.log("Estrategia 2 falló:", e); }

    throw new Error("Todas las estrategias de conexión fallaron");
}

// Lógica de mostrarResultadosPDF (asumiendo que funciona con #pdf-canvas, etc.)
// Revisa si necesitas pasar un urlInput diferente si el modal usa un input distinto
async function mostrarResultadosPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFicha').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFicha').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFicha').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}


// Lógica de mostrarResultadosSeguridadPDF
async function mostrarResultadosSeguridadPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas2" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas2');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFichaSeguridad').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}

// ... (mostrarError y testAPI también son globales) ...

// --- Event Listeners para los botones de búsqueda dentro del modal de edición ---
document.getElementById('btnBuscarFichaModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value;
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalFicha = document.getElementById('modalCarrusel');
    const contenedorFicha = document.getElementById('contenedorCarrusel');
    const urlInputFicha = document.getElementById('ficha_tecnica_ref_modal');

    modalFicha.classList.remove('hidden');
    contenedorFicha.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas técnicas...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5000/buscar_ficha?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorFicha.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas técnicas.</div>';
            return;
        }

        await mostrarResultadosPDF(data.resultados, contenedorFicha, urlInputFicha, modalFicha);
    } catch (error) {
        console.error('Error al buscar ficha técnica:', error);
        contenedorFicha.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

document.getElementById('btnBuscarFichaSeguridadModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value; // Usar el nombre del reactivo del modal
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalSeguridad = document.getElementById('modalCarrusel2');
    const contenedorSeguridad = document.getElementById('contenedorCarrusel2');
    const urlInputSeguridad = document.getElementById('ficha_seguridad_ref_modal'); // Input del modal de edición

    modalSeguridad.classList.remove('hidden');
    contenedorSeguridad.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas de seguridad...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5050/buscar_ficha_seguridad?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorSeguridad.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas de seguridad.</div>';
            return;
        }

        await mostrarResultadosSeguridadPDF(data.resultados, contenedorSeguridad, urlInputSeguridad, modalSeguridad);

    } catch (error) {
        console.error('Error al buscar ficha de seguridad en modal:', error);
        // Puedes agregar una función mostrarError si no está ya para este caso
        contenedorSeguridad.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

// Asegúrate de que las funciones cerrarModal() y cerrarModalSeguridad() también estén definidas globalmente
// o adaptadas para cerrar los modales correspondientes.
document.getElementById('cerrarModal').addEventListener('click', () => {
    document.getElementById('modalCarrusel').classList.add('hidden');
});

// Cerrar modal de Ficha de Seguridad
document.getElementById('cerrarModalSeguridad').addEventListener('click', () => {
    document.getElementById('modalCarrusel2').classList.add('hidden');
});

// También puedes cerrar los modales haciendo clic fuera del contenido
document.querySelectorAll('#modalCarrusel, #modalCarrusel2').forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});




// Función global fetchWithFallbacks (copia la que ya tienes en agregarReactivoVista.php)
async function fetchWithFallbacks(url) {
    try {
        const response = await fetch(url, {
            method: 'GET',
            mode: 'cors',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
        });
        if (response.ok) return response;
    } catch (e) { console.log("Estrategia 1 falló:", e); }

    try {
        const proxyUrl = `https://api.allorigins.win/get?url=${encodeURIComponent(url)}`;
        const response = await fetch(proxyUrl);
        if (response.ok) {
            const data = await response.json();
            return new Response(data.contents, {
                status: 200,
                headers: { 'Content-Type': 'application/json' }
            });
        }
    } catch (e) { console.log("Estrategia 2 falló:", e); }

    throw new Error("Todas las estrategias de conexión fallaron");
}

// Lógica de mostrarResultadosPDF (asumiendo que funciona con #pdf-canvas, etc.)
// Revisa si necesitas pasar un urlInput diferente si el modal usa un input distinto
async function mostrarResultadosPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFicha').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFicha').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFicha').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}


// Lógica de mostrarResultadosSeguridadPDF
async function mostrarResultadosSeguridadPDF(pdfUrls, contenedor, urlInputToFill, modalToClose) {
    let currentIndex = 0;

    const displayPdf = async (url) => {
        try {
            contenedor.innerHTML = `
                <canvas id="pdf-canvas2" class="mx-auto my-4 border rounded"></canvas>
                <div class="text-center text-sm text-gray-600">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
            const loadingTask = pdfjsLib.getDocument(url);
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.0 });
            const canvas = document.getElementById('pdf-canvas2');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            await page.render({ canvasContext: context, viewport: viewport }).promise;
        } catch (e) {
            console.log("PDF.js falló, usando Google Viewer:", e);
            contenedor.innerHTML = `
                <iframe src="https://docs.google.com/gview?url=${encodeURIComponent(url)}&embedded=true"
                        class="w-full h-[400px] border rounded"
                        frameborder="0"></iframe>
                <div class="text-center text-sm text-gray-600 mt-2">Documento ${currentIndex + 1} de ${pdfUrls.length}</div>
            `;
        }
    };

    await displayPdf(pdfUrls[currentIndex]);

    document.getElementById('prevFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex - 1 + pdfUrls.length) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('nextFichaSeguridad').onclick = async () => {
        currentIndex = (currentIndex + 1) % pdfUrls.length;
        await displayPdf(pdfUrls[currentIndex]);
    };

    document.getElementById('seleccionarFichaSeguridad').onclick = () => {
        urlInputToFill.value = pdfUrls[currentIndex];
        modalToClose.classList.add('hidden');
    };
}

// ... (mostrarError y testAPI también son globales) ...

// --- Event Listeners para los botones de búsqueda dentro del modal de edición ---
document.getElementById('btnBuscarFichaModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value;
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalFicha = document.getElementById('modalCarrusel');
    const contenedorFicha = document.getElementById('contenedorCarrusel');
    const urlInputFicha = document.getElementById('ficha_tecnica_ref_modal');

    modalFicha.classList.remove('hidden');
    contenedorFicha.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas técnicas...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5000/buscar_ficha?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorFicha.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas técnicas.</div>';
            return;
        }

        await mostrarResultadosPDF(data.resultados, contenedorFicha, urlInputFicha, modalFicha);
    } catch (error) {
        console.error('Error al buscar ficha técnica:', error);
        contenedorFicha.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

document.getElementById('btnBuscarFichaSeguridadModal').addEventListener('click', async () => {
    const nombre = document.getElementById('modal_nombre').value; // Usar el nombre del reactivo del modal
    if (!nombre.trim()) {
        alert("Por favor, ingrese el nombre del reactivo para buscar la ficha.");
        return;
    }

    const modalSeguridad = document.getElementById('modalCarrusel2');
    const contenedorSeguridad = document.getElementById('contenedorCarrusel2');
    const urlInputSeguridad = document.getElementById('ficha_seguridad_ref_modal'); // Input del modal de edición

    modalSeguridad.classList.remove('hidden');
    contenedorSeguridad.innerHTML = '<div class="text-center py-10 text-gray-700">Buscando fichas de seguridad...</div>';

    try {
        const apiUrl = `http://161.132.41.206:5050/buscar_ficha_seguridad?nombre=${encodeURIComponent(nombre)}`;
        let response = await fetchWithFallbacks(apiUrl);

        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status} - ${response.statusText}`);
        }

        const data = await response.json();

        if (!data.resultados || data.resultados.length === 0) {
            contenedorSeguridad.innerHTML = '<div class="text-center text-gray-600 py-10">No se encontraron fichas de seguridad.</div>';
            return;
        }

        await mostrarResultadosSeguridadPDF(data.resultados, contenedorSeguridad, urlInputSeguridad, modalSeguridad);

    } catch (error) {
        console.error('Error al buscar ficha de seguridad en modal:', error);
        // Puedes agregar una función mostrarError si no está ya para este caso
        contenedorSeguridad.innerHTML = `<div class="text-center text-red-600 py-10">Error al cargar fichas: ${error.message}</div>`;
    }
});

// Asegúrate de que las funciones cerrarModal() y cerrarModalSeguridad() también estén definidas globalmente
// o adaptadas para cerrar los modales correspondientes.
document.getElementById('cerrarModal').addEventListener('click', () => {
    document.getElementById('modalCarrusel').classList.add('hidden');
});

// Cerrar modal de Ficha de Seguridad
document.getElementById('cerrarModalSeguridad').addEventListener('click', () => {
    document.getElementById('modalCarrusel2').classList.add('hidden');
});

// También puedes cerrar los modales haciendo clic fuera del contenido
document.querySelectorAll('#modalCarrusel, #modalCarrusel2').forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});



</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
