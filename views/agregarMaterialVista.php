<?php
session_start();
$baseUrl = "/";

include 'partials/header.php';
?>

<div class="max-w-3xl mx-auto bg-white p-8 shadow-lg rounded-lg mt-8">
    <h1 class="text-3xl font-bold text-blue-800 mb-6">➕ Registrar nuevo material</h1>

    <?php if (isset($_SESSION['mensaje']) && !empty($_SESSION['mensaje'])): ?>
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-6">
            <?= htmlspecialchars($_SESSION['mensaje']); ?>
        </div>
    <?php endif; ?>

    <form action="<?= $baseUrl; ?>index.php?c=Material&a=agregarMateriales" method="post" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Nombre -->
        <!-- Nombre -->
        <div class="col-span-1 sm:col-span-2">
        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre del material</label>
        <input type="text" name="nombre" id="nombre" required
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
        <span id="nombreError" class="text-red-600 text-sm mt-1"></span>
        </div>
        <!-- Tipo -->
        <div>
            <label for="id_tipo_material" class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
            <select name="id_tipo_material" id="id_tipo_material" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white focus:ring-blue-500 focus:border-blue-500">
                <option value="" disabled selected>Seleccione un tipo...</option>
                <option value="1">Vidrio</option>
                <option value="2">Plástico</option>
                <option value="3">Metal</option>
                <option value="4">Porcelana</option>
                <option value="5">Papel</option>
                <option value="6">Otro</option>
            </select>
        </div>
        <!-- Cantidad -->
        <div>
            <label for="cantidad_stock" class="block text-sm font-medium text-gray-700 mb-1">Cantidad en stock</label>
            <input type="number" name="cantidad_stock" id="cantidad_stock" required min="0"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <!-- Botón -->
        <div class="col-span-1 sm:col-span-2 flex justify-end pt-4">
            <button type="submit"
                class="bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-700 transition duration-200">
                Guardar material
            </button>
        </div>
    </form>
</div>

<!-- ✅ Modal Bootstrap -->
<div class="modal fade" id="mensajeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aviso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="modalMensaje"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($_SESSION['mensaje'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const mensaje = <?= json_encode($_SESSION['mensaje']); ?>;
    document.getElementById('modalMensaje').textContent = mensaje;
    const modal = new bootstrap.Modal(document.getElementById('mensajeModal'));
    modal.show();
});
</script>
<?php unset($_SESSION['mensaje']); endif; ?>

<?php include 'partials/footer.php'; ?>


<script>
document.getElementById('nombre').addEventListener('blur', function() {
  const nombre = this.value.trim();
  const errorSpan = document.getElementById('nombreError');

  if (nombre.length < 5) {
    errorSpan.textContent = 'El nombre es demasiado corto o nombre inválido';
    return;
  }

  // Llamada AJAX para verificar existencia
  fetch(`<?= $baseUrl; ?>index.php?c=Material&a=verificarNombre&nombre=${encodeURIComponent(nombre)}`)
    .then(res => res.json())
    .then(data => {
      if (data.existe) {
        errorSpan.textContent = `❌ El material "${nombre}" ya está registrado.`;
      } else {
        errorSpan.textContent = '';
      }
    })
    .catch(() => {
      errorSpan.textContent = '⚠ Error al verificar el nombre.';
    });
});
</script>