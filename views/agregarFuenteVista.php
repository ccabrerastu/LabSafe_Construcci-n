<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = "/";

// Determina si es una operación de edición o agregar
$isEdit = isset($fuente) && $fuente !== null;

$pageTitle = $isEdit ? "Editar Dominio" : "Agregar Nuevo Dominio";
$formAction = $isEdit ? "index.php?c=Fuente&a=actualizar" : "index.php?c=Fuente&a=guardar";
$submitButtonText = $isEdit ? "Guardar Cambios" : "Agregar Dominio";

// Inicializa las variables del formulario
$id_fuente_value = $isEdit ? htmlspecialchars($fuente->id_fuente) : '';
$dominio_value = $isEdit ? htmlspecialchars($fuente->dominio) : '';

$statusMessage = $_SESSION['status_message'] ?? null;
unset($_SESSION['status_message']);

?>
<?php include 'partials/header.php'; ?>

<div class="max-w-3xl mx-auto bg-white p-8 shadow-lg rounded-lg mt-8">
    <h1 class="text-3xl font-bold text-blue-800 mb-6"><?php echo $pageTitle; ?></h1>

    <?php if ($statusMessage): ?>
        <div class="mb-4 p-4 rounded text-sm border <?php echo ($statusMessage['type'] === 'success') ? 'bg-green-50 border-green-400 text-green-700' : 'bg-red-50 border-red-400 text-red-700'; ?>">
            <?php echo htmlspecialchars($statusMessage['text']); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo $baseUrl . $formAction; ?>" method="post" class="space-y-6">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id_fuente" value="<?php echo $id_fuente_value; ?>">
        <?php endif; ?>

        <div>
            <label for="dominio" class="block text-sm font-medium text-gray-700 mb-1">Dominio:</label>
            <input type="text" name="dominio" id="dominio" required
                   value="<?php echo $dominio_value; ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit"
                    class="bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-700 transition duration-200">
                <?php echo $submitButtonText; ?>
            </button>
        </div>
    </form>
</div>
<br>
<br>
<?php include 'partials/footer.php'; ?>