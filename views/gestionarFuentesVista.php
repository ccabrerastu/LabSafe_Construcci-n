<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = "/";
$fuentes = $fuentes ?? []; // Asegúrate de que $fuentes esté definido

$statusMessage = $statusMessage ?? null; // Mensaje de éxito/error

?>
<?php include 'partials/header.php'; ?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">Gestión de Fuentes (Dominios)</h1>

<?php if ($statusMessage): ?>
    <div class="mb-4 p-4 rounded text-sm border <?php echo ($statusMessage['type'] === 'success') ? 'bg-green-50 border-green-400 text-green-700' : 'bg-red-50 border-red-400 text-red-700'; ?>">
        <?php echo htmlspecialchars($statusMessage['text']); ?>
    </div>
<?php endif; ?>

<div class="mb-4">
    <a href="<?php echo $baseUrl; ?>index.php?c=Fuente&a=agregar"
       class="inline-flex items-center bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i> Agregar Dominio
    </a>
</div>

<div class="overflow-x-auto shadow-xl rounded-xl bg-white ring-1 ring-gray-200">
    <table class="min-w-full text-sm text-left text-gray-800">
        <thead class="text-xs text-gray-700 uppercase bg-blue-50 border-b border-gray-200">
            <tr>
                <th class="px-6 py-3">ID</th>
                <th class="px-6 py-3">Dominio</th>
                <th class="px-6 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($fuentes)): ?>
                <?php foreach ($fuentes as $index => $fuente): ?>
                    <tr class="border-b hover:bg-blue-50 transition <?php echo ($index % 2 === 0) ? 'bg-white' : 'bg-gray-50';  ?>">
                        <td class="px-6 py-4 font-medium">
                            <?php echo htmlspecialchars($fuente->id_fuente ?? 'N/A'); ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php echo htmlspecialchars($fuente->dominio ?? 'N/A'); ?>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="<?php echo $baseUrl; ?>index.php?c=Fuente&a=editar&id=<?php echo htmlspecialchars($fuente->id_fuente); ?>"
                               class="inline-flex items-center px-3 py-1 bg-yellow-400 text-gray-900 font-medium text-sm rounded hover:bg-yellow-500 transition">
                                ✏️
                            </a>
                            <a href="<?php echo $baseUrl; ?>index.php?c=Fuente&a=eliminar&id=<?php echo htmlspecialchars($fuente->id_fuente); ?>"
                               class="inline-flex items-center px-3 py-1 bg-red-500 text-white font-medium text-sm rounded hover:bg-red-600 transition"
                               onclick="return confirm('¿Estás seguro de eliminar este dominio? Esta acción no se puede deshacer.');">
                                🗑️
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                        No hay dominios registrados.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'partials/footer.php'; ?>