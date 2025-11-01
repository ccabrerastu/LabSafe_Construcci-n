<!-- Rq funcional 1, iniciar sesión , 08/08/25-->
 <!--Esta vista se mostrará si el usuario es docente-->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Rq. Funcional 01, Camila, 08/08/25 
$nombre = $_SESSION['nombre_docente'] ?? '';
$apellido = $_SESSION['apellido_docente'] ?? '';
$idDocente = $_SESSION['idusuario'] ?? null;?>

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
        $horario[$intervalo][$diaEsp][] = $clase; // 👈 ahora es array
    }
}
//echo '<pre>'; var_dump($clasesSemana); echo '</pre>';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario del Estudiante</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen bg-white">
    <?php include "views/partials/header2.php"; ?>
<main class="flex-grow px-4 md:px-6 py-8 bg-gray-50">
    <h2 class="text-1xl md:text-2xl mb-6 text-gray-800 font-bold leading-snug">
    ¡Hola <span class="text-[#1E3A8A]"><?= htmlspecialchars($nombre . ' ' . $apellido) ?></span>!<br>
    <span class="text-gray-700 text-lg md:text-xl font-medium">
        Estas son tus clases registradas para esta semana.
    </span>
</h2>
 <div class="max-w-6xl mx-auto mb-6 px-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <!-- Botón anterior -->
        <a href="index.php?c=Dashboard&a=index2&semana=<?= $semanaOffset - 1 ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 w-full sm:w-auto text-center">
            ← 
        </a>

        <div class="text-center text-gray-800 text-base md:text-lg flex-grow">
    <span class="font-semibold text-[#1E3A8A]">Semana del</span>
    <span class="font-medium"><?= date('d/m/Y', $lunesSemana) ?></span>
    <span class="font-semibold text-[#1E3A8A]">al</span>
    <span class="font-medium"><?= date('d/m/Y', strtotime('+4 days', $lunesSemana)) ?></span>
</div>
        <a href="index.php?c=Dashboard&a=index2&semana=<?= $semanaOffset + 1 ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 w-full sm:w-auto text-center">
             →
        </a>
    </div>
</div>
       
    <div class="overflow-x-auto mb-12">
        

        <table class="min-w-full divide-y divide-gray-300 rounded shadow bg-white">
            <thead class=" bg-gray-200 text-gray-800 text-left text-sm font-semibold uppercase">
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
        <td class="px-4 py-2 font-semibold text-gray-800"><?= htmlspecialchars($intervalo) ?></td>
        <?php foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'] as $dia): ?>
            <td class="px-4 py-2 align-top space-y-2">
                <?php if (!empty($horario[$intervalo][$dia])): ?>
                    <?php foreach ($horario[$intervalo][$dia] as $clase): ?>
                        <?php $ruta = $clase['ruta_pdf'] ?? ''; ?>
                        <div 
                            onclick='abrirModal(<?= json_encode($ruta, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' 
                            class="bg-blue-100 border border-blue-300 rounded-xl p-3 shadow-md w-full cursor-pointer transition hover:bg-blue-200"
                        >
                            <h3 class="text-blue-800 font-semibold text-sm leading-snug mb-1">
                                <?= htmlspecialchars($clase['nombre_curso']) ?>
                            </h3>
                            <p class="text-xs text-gray-700">
                                <span class="font-medium">Laboratorio:</span> <?= htmlspecialchars($clase['laboratorio']) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-gray-400 italic text-xs">—</div>
                <?php endif; ?>
            </td>
        <?php endforeach; ?>
    </tr>
<?php endforeach; ?>
</tbody>
        </table>
    </div>
</main>

    <?php include "views/partials/footer.php"; ?>

<div id="modalClase" class="fixed inset-0 bg-black bg-opacity-40 z-50 hidden flex justify-center items-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative animate-fade-in">
        <button onclick="cerrarModal()" class="absolute top-2 right-3 text-gray-400 hover:text-gray-700 text-lg">
            &times;
        </button>

        <h2 class="text-xl font-semibold text-blue-700 mb-2">¡No olvides tu clase!</h2>
        <p class="text-gray-700">Revisa los materiales necesarios y llega puntual. 💼🔬</p>

        <!-- Acciones -->
        <div class="mt-6 flex flex-col gap-3">
            <!-- Botón Ficha -->
            <a id="btnFicha" href="#" target="_blank"
               class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700 transition hidden text-center">
               Visualizar ficha
            </a>

            <!-- Mensaje si no hay ficha -->
            <span id="sinFichaMsg" class="hidden text-sm text-red-500 font-medium text-center">
                No hay ficha disponible para esta clase.
            </span>

            <!-- Botón Protocolo (fijo) -->
            <a href="assets/docs/PROTOCOLO1.PDF" target="_blank"
               class="bg-green-600 text-white font-semibold px-4 py-2 rounded hover:bg-green-700 transition text-center">
               Visualizar protocolo de uso de laboratorio
            </a>
        </div>
    </div>
</div>
</body>
</html>

<script>
    const sidebar = document.getElementById('sidebar');
    const btn = document.getElementById('hamburger-btn');
    btn?.addEventListener('click', () => {
        sidebar?.classList.toggle('-translate-x-full');
    });
</script>
<script>
function abrirModal(rutaPDF = '') {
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

function cerrarModal() {
    const modal = document.getElementById('modalClase');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}
</script>

</body>
</html>
