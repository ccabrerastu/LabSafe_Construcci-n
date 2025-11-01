<?php
$baseUrl = "/";


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreUsuario = isset($_SESSION['nombre_docente']) ? htmlspecialchars($_SESSION['nombre_docente']) : 'Usuario';




$errors = [];

?>
<?php
    
    include 'partials/header.php'; 
?>

<p class="text-lg text-gray-700 mb-6">
    Hola <span class="font-semibold"><?php echo $nombreUsuario; ?></span>, estas son las clases que han sido registradas para la semana.
</p>
<h2 class="text-xl font-semibold text-gray-800 mb-4">Clases Registradas</h2>
<div class="overflow-x-auto rounded-lg shadow-lg">
    <table class="min-w-full bg-white text-sm text-gray-800">
        <thead class="bg-blue-100 text-gray-800 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3 text-left">Título</th>
                <th class="px-6 py-3 text-left">Curso</th>
                <th class="px-6 py-3 text-left">Docente</th>
                <th class="px-6 py-3 text-left">Fecha</th>
                <th class="px-6 py-3 text-left">Laboratorio</th>
                <th class="px-6 py-3 text-left">Acciones</th>
            </tr>
        </thead>
<tbody class="text-sm font-[500] text-gray-700">
    <?php if (!empty($clasesRegistradas)): ?>
        <?php foreach ($clasesRegistradas as $index => $clase): ?>
            <tr class="<?php echo $index % 2 === 0 ? 'bg-white' : 'bg-sky-50'; ?> transition duration-200 hover:scale-[1.01] hover:shadow-md">
                <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-semibold">
                    <?php echo htmlspecialchars($clase['titulo_clase']); ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                    <?php echo htmlspecialchars($clase['nombre_curso']); ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1 text-blue-700 font-medium">
                        <i class="fas fa-user-graduate"></i>
                        <?php echo htmlspecialchars($clase['nombre_docente']); ?>
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-semibold shadow-sm">
                        <?php echo htmlspecialchars($clase['fecha_clase']); ?>
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">
                        <?php echo htmlspecialchars($clase['nombre_laboratorio']); ?>
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <?php if (!empty($clase['ruta_pdf'])): ?>
                        <a href="<?php echo htmlspecialchars($clase['ruta_pdf']); ?>" target="_blank"
                            class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-4 py-1.5 rounded-full shadow-sm transition duration-200">
                            <i class="fas fa-file-pdf animate-pulse"></i> Ver/Descargar
                        </a>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 bg-red-100 text-red-600 text-xs font-medium px-3 py-1 rounded-full border border-red-200 shadow-sm">
                            <i class="fas fa-info-circle text-red-500"></i> Sin ficha práctica
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="px-6 py-6 text-center text-gray-500 italic bg-gray-50 rounded">
                No hay clases registradas por el momento.
            </td>
        </tr>
    <?php endif; ?>
</tbody>
    </table>
</div>
<br>
<?php
    include 'partials/footer.php';
?>
