<?php
$baseUrl = "/";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Rq Funcional: Gestionar solicitudes
 * Autor: Iván
 * Fecha: 08/08/2025
 * Descripción: Este requerimiento permite al administrador aceptar o rechazar solicitudes.
 */
$nombreUsuario = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Admin';

$id_usuario_decision = $_SESSION['idusuario'] ?? null;
$errors = [];
?>

<?php include 'partials/header.php'; ?>
<h1 class="text-3xl font-bold text-blue-800 mb-6">Solicitudes Pendientes de Retiro de Reactivos</h1>

<div class="overflow-x-auto bg-white shadow-lg rounded-lg">
    <table class="min-w-full text-sm text-left text-gray-800">
        <thead class="bg-blue-100 text-xs font-semibold uppercase tracking-wider text-blue-900">
            <tr>
                <th class="px-6 py-4">Solicitante(s)</th>
                <th class="px-6 py-4">F. Solicitud</th>
                <th class="px-6 py-4">F. Uso Previsto</th>
                <th class="px-6 py-4">Curso</th>
                <th class="px-6 py-4">Reactivos Solicitados</th>
                <th class="px-6 py-4">Justificación</th>
                <th class="px-6 py-4 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php if (!empty($solicitudesPendientesAgrupadas)): ?>
                <?php $useWhite = true; ?>
                <?php foreach ($solicitudesPendientesAgrupadas as $solicitud): ?>
                    <?php 
                        $rowClass = $useWhite ? 'bg-white' : 'bg-gray-50';
                        $useWhite = !$useWhite;
                        $idsSolicitud = array_column($solicitud['reactivos'], 'id_solicitud');
                        $estado = $solicitud['estado'] ?? null;
                    ?>
                    <tr class="<?= $rowClass ?> hover:bg-blue-50 transition">
                        <!-- Solicitantes -->
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-normal">
                            <?php foreach ($solicitud['solicitantes'] as $nombre): ?>
                                <div><?= htmlspecialchars($nombre) ?></div>
                            <?php endforeach; ?>
                        </td>

                        <!-- Fecha solicitud -->
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['fecha_solicitud']) ?></td>

                        <!-- Fecha uso -->
                        <td class="px-6 py-4"><?= htmlspecialchars($solicitud['fecha_uso']) ?></td>

                        <!-- Curso -->
                        <td class="px-6 py-4 font-medium text-gray-700"><?= htmlspecialchars($solicitud['curso']) ?></td>

                        <!-- Reactivos -->
                        <td class="px-6 py-4">
                            <ul class="list-disc list-inside text-xs space-y-1">
                                <?php foreach ($solicitud['reactivos'] as $reactivo): ?>
                                    <li>
                                        <?= htmlspecialchars($reactivo['nombre']) ?> (<?= htmlspecialchars($reactivo['cantidad']) ?>)
                                        <?php if ($reactivo['fiscalizado']): ?>
                                            <span class="ml-1 text-red-600 font-bold" title="Reactivo Fiscalizado">*</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </td>

                        <!-- Justificación -->
                        <td class="px-6 py-4 text-xs text-gray-600 max-w-xs truncate" title="<?= htmlspecialchars($solicitud['justificacion']) ?>">
                            <?= htmlspecialchars($solicitud['justificacion']) ?>
                        </td>

                        <!-- Acciones -->
                        <td class="px-6 py-4 text-center space-y-2">
                            <?php if (is_string($estado) && strcasecmp($estado, 'Pendiente') === 0): ?>
                                <!-- Botón Aceptar -->
                                <a href="#"
                                onclick='openModal(event, "aceptar", <?= json_encode($idsSolicitud) ?>)'
                                class="inline-flex items-center justify-center gap-2 bg-emerald-500 text-white text-xs font-semibold px-4 py-1.5 rounded-full shadow hover:bg-emerald-600 hover:shadow-md transition duration-200"
                                title="Aceptar Solicitud">
                                    <i class="fas fa-check-circle"></i>
                                    Aceptar
                                </a>

                                <!-- Botón Rechazar -->
                                <a href="#"
                                onclick='openModal(event, "rechazar", <?= json_encode($idsSolicitud) ?>)'
                                class="inline-flex items-center justify-center gap-2 bg-rose-500 text-white text-xs font-semibold px-4 py-1.5 rounded-full shadow hover:bg-rose-600 hover:shadow-md transition duration-200"
                                title="Rechazar Solicitud">
                                    <i class="fas fa-times-circle"></i>
                                    Rechazar
                                </a>
                            <?php elseif (strcasecmp($estado, 'Aceptada') === 0): ?>
                                <span class="inline-block bg-emerald-100 text-emerald-700 font-semibold text-xs px-3 py-1 rounded-full">
                                    <i class="fas fa-check-circle mr-1"></i> Aceptada
                                </span>
                            <?php elseif (strcasecmp($estado, 'Rechazado') === 0): ?>
                                <span class="inline-block bg-rose-100 text-rose-700 font-semibold text-xs px-3 py-1 rounded-full">
                                    <i class="fas fa-times-circle mr-1"></i> Rechazada
                                </span>
                            <?php elseif (strcasecmp($estado, 'Registrado') === 0): ?>
                            <span class="inline-block bg-gray-200 text-gray-800 font-semibold text-xs px-3 py-1 rounded-full">
                                <i class="fas fa-clipboard-check mr-1"></i> Registrado
                            </span>
                            <?php else: ?>
                                <span class="text-gray-600 font-medium"><?= htmlspecialchars($estado ?? '') ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="bg-white">
                    <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                        No hay solicitudes pendientes.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div id="decisionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded p-6 w-full max-w-md">
    <h2 id="modalTitle" class="text-xl font-semibold mb-4">Confirmar acción</h2>
    <form id="decisionForm" method="POST" action="index.php?c=Solicitud&a=actualizarEstadoSolicitud">
        <input type="hidden" name="estado" id="modalEstado">
        <input type="hidden" name="valor" id="modalSolicitudId">
        <label class="block mb-2 text-sm">Nota (opcional):</label>
        <textarea name="nota" id="nota" rows="3" class="w-full border rounded p-2 mb-4 text-sm"></textarea>
        <div id="resultadoMensaje" class="text-red-600 text-sm mb-4 hidden"></div>
        <div class="flex justify-end space-x-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
            <button type="submit" class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Confirmar</button>
        </div>
    </form>
  </div>
</div>
<br>
<br>
<br>
<br>

<?php include 'partials/footer.php'; ?>

<?php
// Solo mostrar debug si se necesita
// var_dump($_POST['id_solicitud'] ?? 'No llegó id_solicitud');
// var_dump($_POST['estado'] ?? 'No llegó estado');
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('decisionModal');
    const titulo = document.getElementById('modalTitle');
    const inputId = document.getElementById('modalSolicitudId');
    const inputEstado = document.getElementById('modalEstado');
    const resultadoBox = document.getElementById('resultadoMensaje');
    const textareaNota = document.getElementById('nota');

    // Función para abrir el modal
    window.openModal = function(event, accion, idSolicitud) {
         event.preventDefault();
    titulo.textContent = (accion === 'aceptar') ? 'Aceptar Solicitud' : 'Rechazar Solicitud';
    inputEstado.value = (accion === 'aceptar') ? 'Aceptada' : 'Rechazado';
    inputId.value = JSON.stringify(idSolicitud); 
    textareaNota.value = '';
    resultadoBox.classList.add('hidden');
    modal.classList.remove('hidden');

    };

    // Función para cerrar el modal
    window.closeModal = function() {
        modal.classList.add('hidden');
    };

    // Manejo del envío del formulario con validación y depuración
    document.getElementById('decisionForm').addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(this);

        // 📌 Depuración: Ver datos antes de enviarlos
        console.log("📌 Datos enviados:", Object.fromEntries(formData.entries()));

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData
            });

            const text = await response.text();
            console.log("📌 Respuesta del servidor:", text); // Muestra lo que responde el backend

            if (response.ok) {
                closeModal();
                location.reload();
            } else {
                resultadoBox.textContent = text;
                resultadoBox.classList.remove('hidden');
            }
        } catch (err) {
            console.error('❌ Error al enviar solicitud:', err);
            resultadoBox.textContent = 'Error de comunicación con el servidor.';
            resultadoBox.classList.remove('hidden');
        }
    });

    // Cerrar modal al hacer clic fuera de él
    modal.addEventListener('click', e => {
        if (e.target.id === 'decisionModal') closeModal();
    });

    // Cerrar modal con tecla "Escape"
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeModal();
    });
});

</script>
