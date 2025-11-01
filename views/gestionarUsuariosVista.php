<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$statusMessage = $statusMessage ?? ($_SESSION['status_message'] ?? null);
unset($_SESSION['status_message']);

if (!isset($usuarios)) {
    $usuarios = []; 
}
if (!isset($baseUrl)) {
    $baseUrl = "/";
}


$loggedInUserCodigo = $_SESSION['codigo_institucional'] ?? null;
$loggedInUserRol = $_SESSION['idRol'] ?? null; 
$isSuperAdmin = ($loggedInUserCodigo === '212324'); 

?>
<?php include 'partials/header.php'; ?>

<h1 class="text-2xl font-bold text-blue-900 mb-6">Gestión de Usuarios</h1>

<?php if ($statusMessage): ?>
    <div class="mb-4 p-4 rounded text-sm border <?php echo ($statusMessage['type'] === 'success') ? 'bg-green-50 border-green-400 text-green-700' : 'bg-red-50 border-red-400 text-red-700'; ?>">
        <?php echo htmlspecialchars($statusMessage['text']); ?>
    </div>
<?php endif; ?>

<div class="mb-6">
    <a href="index.php?c=Usuario&a=agregar"
       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded shadow transition">
        <i class="fas fa-user-plus"></i> Agregar Usuario
    </a>
</div>

<div class="overflow-x-auto shadow-lg sm:rounded-lg">
    <!--Rq Funcional 2 - Gestionar usuario , Ivan, 08/08/25
    Esta tabla muestra una lista de usuarios con su nombre, rol actual e incluye botones para asignar o quitar el rol de
    administrador según el rol del usuario y los permisos del administrador que visualiza la tabla.-->
    <table class="w-full text-sm text-left text-gray-800">
        <thead class="text-xs uppercase bg-slate-100 text-slate-700">
            <tr>
                <th class="px-6 py-3">Nombre</th>
                <th class="px-6 py-3">Rol Actual</th>
                <th class="px-6 py-3 text-center">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $index => $usuario): ?>
                    <tr class="<?= $index % 2 === 0 ? 'bg-white' : 'bg-slate-50' ?> hover:bg-blue-50 transition">
                        <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                            <?= htmlspecialchars($usuario['nombre_completo'] ?? 'N/A') ?>
                        </td>
                        <td class="px-6 py-4 flex items-center gap-2">
                            <?php
                                $rol = $usuario['rol'] ?? 'N/A';
                                $icono = match ($rol) {
                                    'Administrador' => '🛡️',
                                    'Docente'       => '👨‍🏫',
                                    'Estudiante'    => '🎓',
                                    default         => '👤'
                                };
                                $badgeColor = match ($rol) {
                                    'Administrador' => 'bg-yellow-100 text-yellow-800',
                                    'Docente'       => 'bg-blue-100 text-blue-800',
                                    'Estudiante'    => 'bg-green-100 text-green-800',
                                    default         => 'bg-slate-200 text-slate-800',
                                };
                            ?>
                            <span class="text-xl"><?= $icono ?></span>
                            <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full <?= $badgeColor ?>">
                                <?= htmlspecialchars($rol) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php
                                $userId = $usuario['idusuario'] ?? null;
                                $isUserAdmin = ($usuario['rol'] ?? '') === 'Administrador';
                                $linkHref = '#';
                                $linkText = '';
                                $linkClass = 'bg-gray-400 text-white opacity-50 cursor-not-allowed';
                                $confirmScript = 'return false;';

                                if ($userId) {
                                    if ($isUserAdmin) {
                                        if ($isSuperAdmin) {
                                            $linkHref = $baseUrl . 'index.php?c=Usuario&a=quitarRolAdmin&id=' . htmlspecialchars($userId);
                                            $linkText = 'Quitar Admin';
                                            $linkClass = 'bg-red-500 hover:bg-red-600 text-white';
                                            $confirmScript = "return confirm('¿Quitar el rol de Administrador a este usuario?');";
                                        } else {
                                            $linkText = 'Admin';
                                        }
                                    } else {
                                        $linkHref = $baseUrl . 'index.php?c=Usuario&a=asignarRolAdmin&id=' . htmlspecialchars($userId);
                                        $linkText = 'Asignar Admin';
                                        $linkClass = 'bg-blue-600 hover:bg-blue-700 text-white';
                                        $confirmScript = "return confirm('¿Asignar el rol de Administrador a este usuario?');";
                                    }
                                } else {
                                    $linkText = 'Error';
                                }
                            ?>

                            <?php if ($linkText && !in_array($linkText, ['Admin', 'Error'])): ?>
                                <a href="<?= $linkHref ?>"
                                   onclick="<?= $confirmScript ?>"
                                   class="inline-block text-xs font-semibold px-4 py-1.5 rounded-full shadow transition <?= $linkClass ?>">
                                    <?= $linkText ?>
                                </a>
                            <?php elseif ($linkText === 'Admin'): ?>
                                <span class="text-xs italic text-gray-500">Admin (Fijo)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">No hay usuarios registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<br>
<br>
<?php include 'partials/footer.php'; ?>
