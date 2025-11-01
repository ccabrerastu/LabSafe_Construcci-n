<!-- Rq funcional 1, iniciar sesión , 08/08/25-->
 <!--Esta vista se mostrará si el usuario es administrador -->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../model/ReactivoModel.php';
// Rq. Funcional 01, Camila, 08/08/25
$nombre = $_SESSION['nombre_docente'] ?? '';
$apellido = $_SESSION['apellido_docente'] ?? '';
$idDocente = $_SESSION['idusuario'] ?? null;?>
<?php
$reactivoModel = new ReactivoModel();
$reactivos = $reactivoModel->obtenerReactivos();  // Consulta directa a BD

$hoy = strtotime(date('Y-m-d'));
$proximosAVencer = [];
$bajoStock = [];

foreach ($reactivos as $r) {
    $fechaVencimiento = strtotime($r['fecha_vencimiento']);
    $diferenciaDias = ($fechaVencimiento - $hoy) / (60 * 60 * 24);
    $cantidad = intval($r['cantidad']);

    if ($diferenciaDias <= 14) {
        $proximosAVencer[] = $r;
    }

    if ($cantidad <= 5) {
        $bajoStock[] = $r;
    }
}
?>
<?php // echo '<pre>'; var_dump($clasesRegistradas); echo '</pre>'; ?>

<?php
// 🟡 Paso 1: Control del desplazamiento de semana
$semanaOffset = isset($_GET['semana']) ? intval($_GET['semana']) : 0;

// 🗓️ Calcular el lunes de la semana correspondiente
$lunesSemana = strtotime("monday this week +{$semanaOffset} week");
$fechaInicioSemana = date('Y-m-d', $lunesSemana);
$fechaFinSemana = date('Y-m-d', strtotime('+4 days', $lunesSemana)); // solo lunes a viernes

// 🟢 Paso 2: Obtener las clases de esa semana del docente
?>

<?php
// Intervalos fijos
$intervalos = [
    '08:00 - 10:00',
    '10:00 - 12:00',
    '12:00 - 14:00',
    '14:00 - 16:00',
    '16:00 - 18:00'
];

// Días en español
$diasSemana = [
    'Monday' => 'Lunes',
    'Tuesday' => 'Martes',
    'Wednesday' => 'Miércoles',
    'Thursday' => 'Jueves',
    'Friday' => 'Viernes'
];

// Inicializar matriz de horario
$horario = [];

// Función para encontrar el intervalo según hora de inicio
function encontrarIntervalo($horaInicio) {
    $hora = substr($horaInicio, 0, 5);
    $intervalos = [
        '08:00 - 10:00' => ['08:00', '10:00'],
        '10:00 - 12:00' => ['10:00', '12:00'],
        '12:00 - 14:00' => ['12:00', '14:00'],
        '14:00 - 16:00' => ['14:00', '16:00'],
        '16:00 - 18:00' => ['16:00', '18:00'],
    ];

    foreach ($intervalos as $intervalo => [$inicio, $fin]) {
        if ($hora >= $inicio && $hora < $fin) {
            return $intervalo;
        }
    }
    return null;
}

// Llenar la matriz de horario
foreach ($clasesSemana as $clase) {
    $intervalo = encontrarIntervalo($clase['hora_inicio']);
    $diaIngles = date('l', strtotime($clase['fecha_clase']));
    $diaEsp = $diasSemana[$diaIngles] ?? null;

    if ($intervalo && $diaEsp) {
        $horario[$intervalo][$diaEsp] = $clase;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>LABSAFE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white  flex flex-col">

    <!-- Header -->
   <?php include "views/partials/header.php"; ?>

 <main class="flex-grow px-6 py-10 bg-gray-50">
    <h1 class="text-3xl font-bold text-gray-800 mb-3">Bienvenido a <span class="text-blue-600">LABSAFE</span></h1>
    <p class="text-gray-600 mb-8">Estas son las clases registradas:</p>
<div class="max-w-6xl mx-auto mb-4 px-4">
    <div class="flex items-center justify-between">
        <!-- Botón anterior -->
        <a href="index.php?c=Dashboard&a=index&semana=<?= $semanaOffset - 1 ?>" 
           class="bg-gray-500 text-white px-3 py-2 rounded-md hover:bg-gray-600 transition duration-200 text-sm">
            ← 
        </a>

        <div class="text-center text-gray-800 text-base md:text-lg">
            <span class="font-semibold text-gray-700">Semana del</span>
            <span class="font-medium"><?= date('d/m/Y', $lunesSemana) ?></span>
            <span class="font-semibold text-gray-700">al</span>
            <span class="font-medium"><?= date('d/m/Y', strtotime('+4 days', $lunesSemana)) ?></span>
        </div>

       
        <a href="index.php?c=Dashboard&a=index&semana=<?= $semanaOffset + 1 ?>" 
           class="bg-gray-500 text-white px-3 py-2 rounded-md hover:bg-gray-600 transition duration-200 text-sm">
             →
        </a>
    </div>
</div>
    <div class="overflow-x-auto mb-12">
       <table class="min-w-full divide-y divide-gray-300 rounded shadow bg-white">
        <thead class="bg-gray-200 text-gray-800 text-left text-sm font-semibold uppercase">
        <tr>
            <th class="px-4 py-3">Hora</th>
            <th class="px-4 py-3 w-38">Lunes</th>
            <th class="px-4 py-3 w-38">Martes</th>
            <th class="px-4 py-3 w-38">Miércoles</th>
            <th class="px-4 py-3 w-38">Jueves</th>
            <th class="px-4 py-3 w-38">Viernes</th>
        </tr>
    </thead>
<tbody class="divide-y divide-gray-200 text-gray-700 text-sm">
    <?php foreach ($intervalos as $intervalo): ?>
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 font-semibold text-gray-800"><?= $intervalo ?></td>
            <?php foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'] as $dia): ?>
                <td class="px-4 py-2 align-top">
                    <?php if (isset($horario[$intervalo][$dia])): 
                        $clase = $horario[$intervalo][$dia]; 
                        $rutaPdf = $clase['ruta_pdf'] ?? ''; // Ahora viene directamente
                    ?>
                        <div onclick='abrirModal2(<?php echo json_encode($rutaPdf); ?>)' 
                             class="bg-blue-50 border border-blue-200 rounded-lg p-3 shadow-sm w-fit max-w-xs cursor-pointer">
                            <p class="text-sm font-semibold text-blue-800 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a4 4 0 00-4 4v2H5a2 2 0 00-2 2v7a2 2 0 002 2h10a2 2 0 002-2v-7a2 2 0 00-2-2h-1V6a4 4 0 00-4-4zM8 6a2 2 0 114 0v2H8V6zm-3 4h10v7H5v-7z"/>
                                </svg>
                                <?= htmlspecialchars($clase['nombre_docente'] . ' ' . $clase['apellido_docente']) ?>
                            </p>
                            <p class="text-sm text-gray-700 mt-1">
                                <span class="font-medium">Curso:</span> <?= htmlspecialchars($clase['nombre_curso']) ?>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                <span class="font-medium">Laboratorio:</span> <?= htmlspecialchars($clase['laboratorio']) ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <span class="text-gray-300 italic">—</span>
                    <?php endif; ?>
                </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>
    </div>
<!-- Modal -->
<div id="modalClase" class="fixed inset-0 bg-black bg-opacity-40 z-50 hidden flex justify-center items-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative animate-fade-in">
        <button onclick="cerrarModal2()" class="absolute top-2 right-3 text-gray-400 hover:text-gray-700 text-lg">
            &times;
        </button>
        <h2 class="text-xl font-semibold text-blue-700 mb-2">Registro de la ficha práctica de la clase</h2>
        <p class="text-gray-700">Revise la ficha registrada por el docente. 💼🔬</p>

        <!-- Botón Visualizar Ficha -->
        <div class="mt-6 flex justify-end">
                <a id="btnFicha" href="#" target="_blank"
                class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700 transition hidden">
                Visualizar ficha
                </a>
                <span id="sinFichaMsg" class="hidden text-sm text-red-500 font-medium mt-2">
                No hay ficha disponible para esta clase.
                </span>
        </div>
    </div>
</div>


    <!-- Reactivos próximos a vencer -->
<section class="mb-10">
    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
            <path d="M8.257 3.099c.366-.446.99-.446 1.356 0l7 8.572A1 1 0 0115.927 14H4.073a1 1 0 01-.686-1.729l7-8.572zM11 14a1 1 0 10-2 0 1 1 0 002 0z"/>
        </svg>
        Reactivos próximos a vencer (≤ 30 días)
    </h2>

    <div class="overflow-x-auto rounded-lg shadow ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-100 text-gray-700 text-sm font-semibold uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">F. Vencimiento</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-800">
                <?php foreach ($proximosAVencer as $r): ?>
                    <tr class="hover:bg-yellow-50 transition">
                        <td class="px-6 py-3 whitespace-nowrap"><?= htmlspecialchars($r['nombre']) ?></td>
                        <td class="px-6 py-3 font-medium"><?= date("d/m/Y", strtotime($r['fecha_vencimiento'])) ?></td>
                        <td class="px-6 py-3 text-center">
                            <button onclick='abrirModal(<?= json_encode(array_merge($r, ['id' => $r['id_reactivo']]), JSON_HEX_APOS | JSON_HEX_QUOT) ?>, "fecha")'
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-sm text-blue-600 border border-blue-300 rounded-md bg-white hover:bg-blue-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path d="M15 12H9m12 0A9 9 0 1112 3a9 9 0 019 9z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Ver
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($proximosAVencer)): ?>
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500 italic">No hay reactivos por vencer en los próximos 30 días.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

    <!-- Reactivos con bajo stock -->
<section class="mb-10">
    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
            <path d="M8.257 3.099c.366-.446.99-.446 1.356 0l7 8.572A1 1 0 0115.927 14H4.073a1 1 0 01-.686-1.729l7-8.572zM11 14a1 1 0 10-2 0 1 1 0 002 0z"/>
        </svg>
        Reactivos con bajo stock (≤ 5 unidades)
    </h2>

    <div class="overflow-x-auto rounded-lg shadow ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-100 text-gray-700 text-sm font-semibold uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">Cantidad</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-800">
                <?php foreach ($bajoStock as $r): ?>
                    <tr class="hover:bg-red-50 transition">
                        <td class="px-6 py-3 whitespace-nowrap"><?= htmlspecialchars($r['nombre']) ?></td>
                        <td class="px-6 py-3 font-medium">
                            <?= intval($r['cantidad'] ?? 0) . ' ' . htmlspecialchars($r['nombre_unidad'] ?? '') ?>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <button onclick='abrirModal(<?= json_encode(array_merge($r, ['id' => $r['id_reactivo']]), JSON_HEX_APOS | JSON_HEX_QUOT) ?>, "stock")'
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-sm text-blue-600 border border-blue-300 rounded-md bg-white hover:bg-blue-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                     viewBox="0 0 24 24">
                                    <path d="M15 12H9m12 0A9 9 0 1112 3a9 9 0 019 9z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Ver
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($bajoStock)): ?>
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500 italic">Todos los reactivos tienen stock suficiente.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</main>


    <!-- Footer -->
    
<div id="modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 backdrop-blur-sm hidden">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 transform transition-all scale-100">
        <h2 class="text-xl font-semibold text-gray-800 mb-4" id="modal-title">Editar Reactivo</h2>

        <form id="modal-form" method="POST" action="index.php?c=Reactivo&a=actualizarReactivoDesdeModal" onsubmit="return prepararEnvio()">
            <input type="hidden" id="modal-id" name="id" />
            <input type="hidden" id="modal-tipo" name="tipo" />
            <input type="hidden" id="modal-valor" name="valor" />

            <div id="fecha-container" class="mb-4">
                <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1">Fecha de Vencimiento</label>
                <input type="date" id="fecha" name="fecha"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200" />
            </div>

            <div id="cantidad-container" class="mb-4 hidden">
                <label for="cantidad" class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200" />
            </div>

            <div class="flex justify-end mt-6 space-x-3">
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-900 transition">
    Guardar
</button>
                <button type="button" onclick="cerrarModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>
<br>
<br>
<script>
function abrirModal2(rutaPDF = '') {
    const modal = document.getElementById('modalClase');
    const btnFicha = document.getElementById('btnFicha');
    const sinFichaMsg = document.getElementById('sinFichaMsg');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    if (rutaPDF && rutaPDF.trim() !== '') {
        btnFicha.href = rutaPDF;
        btnFicha.classList.remove('hidden');
        sinFichaMsg.classList.add('hidden');
    } else {
        btnFicha.classList.add('hidden');
        sinFichaMsg.classList.remove('hidden');
    }
}

function cerrarModal2() {
    const modal = document.getElementById('modalClase');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}
</script>
</body>
</html>
<?php include "views/partials/footer.php"; ?>


<script>
 function abrirModal(datos, tipo) {
  document.getElementById('modal-id').value = datos.id || '';
  document.getElementById('modal-tipo').value = tipo || '';
  
  if (tipo === 'stock') {
    document.getElementById('cantidad-container').classList.remove('hidden');
    document.getElementById('fecha-container').classList.add('hidden');
    document.getElementById('cantidad').value = datos.cantidad ?? '';
    document.getElementById('fecha').value = '';
    document.getElementById('modal-valor').value = datos.cantidad ?? '';
  } else if (tipo === 'reactivo' || tipo === 'fecha') {
    document.getElementById('fecha-container').classList.remove('hidden');
    document.getElementById('cantidad-container').classList.add('hidden');
    document.getElementById('fecha').value = datos.fecha_vencimiento ?? '';
    document.getElementById('cantidad').value = '';
    document.getElementById('modal-valor').value = datos.fecha_vencimiento ?? '';
  }

  document.getElementById('modal').classList.remove('hidden');
}

  function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');

    document.getElementById('modal-id').value = '';
    document.getElementById('fecha').value = '';
    document.getElementById('cantidad').value = '';
  }
function prepararEnvio() {
  const tipo = document.getElementById('modal-tipo').value;
if (tipo === 'stock') {
  document.getElementById('modal-valor').value = document.getElementById('cantidad').value;
} else {
  document.getElementById('modal-valor').value = document.getElementById('fecha').value;
}
  const id = document.getElementById('modal-id').value;
  if (!id) {
    alert('ID del reactivo no definido');
    return false;
  }

  return true; 
}

</script>