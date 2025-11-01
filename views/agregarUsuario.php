<?php
$baseUrl = "/";

if (!isset($formData)) {
    $formData = [
        'nombre' => '',
        'apellidos' => '',
        'codigo_institucional' => '',
        'email' => '',
        'rol' => ''
    ];
}
if (!isset($formErrors)) {
    $formErrors = [];
}
include 'partials/header.php';
?>

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-200 mt-8">
    <h1 class="text-3xl font-bold text-blue-900 mb-6 flex items-center gap-3">
        <i class="fas fa-user-plus text-blue-700"></i> Agregar Nuevo Usuario
    </h1>

    <!--Rq Funcional 2 - Gestionar usuario , Ivan, 08/08/25
    Esta form permite ingresar y enviar los datos necesarios para registrar un nuevo usuario
    (nombre, apellidos, código, correo, contraseña y rol) al controlador Usuario usando el método agregarUsuario.-->
    <form action="<?= $baseUrl ?>index.php?c=Usuario&a=agregarUsuario" method="post" class="space-y-6">
        <!-- Nombre -->
        <div>
            <label for="nombre" class="block mb-1 font-semibold text-gray-700">Nombre:</label>
            <input type="text" name="nombre" id="nombre"
                   value="<?= htmlspecialchars($formData['nombre']) ?>"
                   class="w-full border rounded px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['nombre']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
            <?php if (isset($formErrors['nombre'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['nombre'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Apellidos -->
        <div>
            <label for="apellidos" class="block mb-1 font-semibold text-gray-700">Apellidos:</label>
            <input type="text" name="apellidos" id="apellidos"
                   value="<?= htmlspecialchars($formData['apellidos']) ?>"
                   class="w-full border rounded px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['apellidos']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
            <?php if (isset($formErrors['apellidos'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['apellidos'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Código Institucional -->
        <div>
            <label for="codigo_institucional" class="block mb-1 font-semibold text-gray-700">Código Institucional:</label>
            <input type="text" name="codigo_institucional" id="codigo_institucional"
                   value="<?= htmlspecialchars($formData['codigo_institucional']) ?>"
                   class="w-full border rounded px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['codigo_institucional']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
            <?php if (isset($formErrors['codigo_institucional'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['codigo_institucional'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Email -->
        <div>
            <label for="email" class="block mb-1 font-semibold text-gray-700">Correo Institucional:</label>
            <input type="email" name="email" id="email"
                   value="<?= htmlspecialchars($formData['email']) ?>"
                   class="w-full border rounded px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['email']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
            <?php if (isset($formErrors['email'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['email'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Contraseña -->
        <div>
            <label for="contrasena" class="block mb-1 font-semibold text-gray-700">Contraseña:</label>
            <input type="password" name="contrasena" id="contrasena"
                   class="w-full border rounded px-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['contrasena']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
            <?php if (isset($formErrors['contrasena'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['contrasena'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Rol -->
        <div>
            <label for="rol" class="block mb-1 font-semibold text-gray-700">Rol del Usuario:</label>
            <select name="rol" id="rol"
                    class="w-full border rounded px-4 py-2 bg-white shadow-sm focus:ring-2 focus:ring-blue-500 <?php echo isset($formErrors['rol']) ? 'border-red-500' : 'border-gray-300'; ?>" required>
                <option value="" disabled <?= empty($formData['rol']) ? 'selected' : '' ?>>Seleccione un rol...</option>
                <option value="2" <?= $formData['rol'] == '2' ? 'selected' : '' ?>>🛡️ Administrador</option>
                <option value="1" <?= $formData['rol'] == '1' ? 'selected' : '' ?>>👨‍🏫 Docente</option>
            </select>
            <?php if (isset($formErrors['rol'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $formErrors['rol'] ?></p>
            <?php endif; ?>
        </div>
        <!-- Botón -->
        <div class="pt-6 text-right">
            <button type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded shadow transition duration-200">
                <i class="fas fa-save mr-2"></i> Guardar Usuario
            </button>
        </div>
    </form>
</div>
<br>

<?php include 'partials/footer.php'; ?>
