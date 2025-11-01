<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Caso de Uso 010 - Generar fichas de práctica
// Autor: Camila
// Fecha: 08/08/25
// Este requerimiento permite al sistema generar automáticamente fichas de práctica
// a partir de los datos registrados en la base de datos, optimizando el proceso de creación de material de laboratorio.

$baseUrl = "/";

$nombreDocente = isset($_SESSION['nombre_docente']) ? htmlspecialchars($_SESSION['nombre_docente']) : '';
$apellidoDocente = isset($_SESSION['apellido_docente']) ? htmlspecialchars($_SESSION['apellido_docente']) : '';

$nombreCompletoDocente = trim($nombreDocente . ' ' . $apellidoDocente);
$idUsuario = $_SESSION['idusuario'] ?? null;
$fechaActual = date("d/m/Y"); 

// Datos iniciales del formulario (usados cuando la página carga por primera vez sin selección de clase)
// Estos valores se sobrescribirán con los datos de AJAX cuando se seleccione una clase.
$formData = [
    'id_ficha' => null, // Nuevo: para almacenar el ID de la ficha si existe
    'titulo_clase' => '',
    'objetivo' => '',
    // material_usar y reactivos_usar no necesitan valores aquí porque se cargarán dinámicamente
    'cantidad_pasos' => 2, // Cantidad por defecto de pasos si no hay ficha
    'paso' => ['', ''],    // Pasos por defecto
    'pregunta_reporte' => ['', ''] // Preguntas por defecto
];
$formErrors = []; 

// NOTA: $clasesUsuario se carga desde el controlador en FichaControlador::generarFicha()
// Si $clasesUsuario no está definida aquí, es porque la vista se está incluyendo directamente sin pasar por el controlador.
// Asegúrate de que FichaControlador::generarFicha() siempre se ejecute antes de renderizar esta vista.
if (!isset($clasesUsuario)) {
    $clasesUsuario = []; 
}

?>
<?php include 'partials/header2.php'; ?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">Generar Ficha de Prácticas:</h1>
<form id="formFicha" action="<?php echo $baseUrl; ?>index.php?c=Ficha&a=guardarOActualizarFicha" method="post" class="space-y-8 text-sm text-gray-800">

    <input type="hidden" name="id_ficha" id="id_ficha_hidden" value="<?= $formData['id_ficha'] ?>">
    <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($idUsuario) ?>">

    <!-- Docente y Fecha -->
    <div class="bg-white p-6 rounded-xl shadow-md grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nombre_docente" class="block mb-1 font-semibold">Nombre del Docente:</label>
            <input type="text" name="nombre_docente" id="nombre_docente"
                   value="<?php echo $nombreCompletoDocente; ?>"
                   class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                   readonly>
        </div>
        <div>
            <label for="fecha_actual" class="block mb-1 font-semibold">Fecha:</label>
            <input type="text" name="fecha_actual" id="fecha_actual"
                   value="<?php echo $fechaActual; ?>"
                   class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                   readonly>
        </div>
    </div>

    <!-- Selección de Clase -->
    <div class="bg-white p-6 rounded-xl shadow-md space-y-4">
        <h2 class="text-lg font-bold border-b pb-2">Seleccione Clase</h2>
        <div>
            <label for="id_clase" class="block mb-1 font-semibold">Clase:</label>
            <select id="id_clase" name="id_clase" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">-- Elige una clase registrada --</option>
                <?php foreach ($clasesUsuario as $clase): ?>
                    <option value="<?= $clase['id_clase'] ?>" <?= (isset($_POST['id_clase']) && $_POST['id_clase'] == $clase['id_clase']) ? 'selected' : '' ?>>
                        <?= date('d/m/Y', strtotime($clase['fecha'])) ?> | <?= $clase['hora_inicio'] ?> - <?= $clase['hora_fin'] ?> | <?= $clase['laboratorio'] ?> | <?= $clase['curso'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Título y Objetivo -->
    <div class="bg-white p-6 rounded-xl shadow-md space-y-4">
        <h2 class="text-lg font-bold border-b pb-2">Detalles de la Ficha</h2>
        <div>
            <label for="titulo_clase" class="block mb-1 font-semibold">Título de la Práctica:</label>
            <input type="text" name="titulo_clase" id="titulo_clase"
                   class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                   placeholder="Ej: Síntesis de Ácido Acetilsalicílico" required>
        </div>
        <div>
            <label for="objetivo" class="block mb-1 font-semibold">Objetivo de la Práctica:</label>
            <textarea name="objetivo" id="objetivo" rows="3"
                      class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                      placeholder="Describa el objetivo principal de esta práctica." required></textarea>
        </div>
    </div>

    <!-- Materiales y Reactivos -->
    <div class="bg-white p-6 rounded-xl shadow-md space-y-4">
        <div>
            <label for="materiales_usar" class="block mb-1 font-semibold">Materiales a utilizar:</label>
            <textarea name="materiales_usar" id="materiales_usar" rows="3"
                      class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700"
                      readonly placeholder="Materiales cargados desde la clase seleccionada..."></textarea>
            <input type="hidden" name="materiales_usar_data" id="materiales_usar_data">
        </div>
        <div>
            <label for="reactivos_usar" class="block mb-1 font-semibold">Reactivos a utilizar:</label>
            <textarea name="reactivos_usar" id="reactivos_usar" rows="3"
                      class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700"
                      readonly placeholder="Reactivos cargados desde la clase seleccionada..."></textarea>
            <input type="hidden" name="reactivos_usar_data" id="reactivos_usar_data">
        </div>
    </div>

    <!-- Procedimiento -->
    <div class="bg-white p-6 rounded-xl shadow-md space-y-4">
        <h2 class="text-lg font-bold border-b pb-2">Procedimiento</h2>
        <div id="pasos_container">
            <!-- Pasos dinámicos se inyectan aquí -->
        </div>
        <button type="button" id="add_paso"
                class="mt-2 text-blue-600 hover:text-blue-800 font-medium text-sm inline-flex items-center">
            <i class="fas fa-plus-circle mr-1"></i> Añadir Paso
        </button>
    </div>

    <!-- Cuestionario -->
    <div class="bg-white p-6 rounded-xl shadow-md space-y-4">
        <h2 class="text-lg font-bold border-b pb-2">Reporte de la Práctica</h2>
        <div id="preguntas_container">
            <!-- Preguntas dinámicas se inyectan aquí -->
        </div>
        <button type="button" id="add_pregunta"
                class="mt-2 text-blue-600 hover:text-blue-800 font-medium text-sm inline-flex items-center">
            <i class="fas fa-plus-circle mr-1"></i> Añadir Pregunta
        </button>
    </div>

    <!-- Botones -->
    <div class="pt-4 flex flex-wrap gap-4">
        <button type="submit"
                class="bg-green-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-700 transition">
            Guardar Ficha
        </button>
        <button type="button" id="descargar_pdf_btn"
                class="bg-gray-700 text-white font-semibold px-6 py-2 rounded-lg hover:bg-gray-800 transition">
            Descargar Ficha PDF
        </button>
    </div>
</form>
<br>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectClase = document.getElementById('id_clase');
    const idFichaHidden = document.getElementById('id_ficha_hidden');
    const tituloInput = document.getElementById('titulo_clase');
    const objetivoTextarea = document.getElementById('objetivo');
    const materialesTextarea = document.getElementById('materiales_usar');
    const reactivosTextarea = document.getElementById('reactivos_usar');
    const materialesDataInput = document.getElementById('materiales_usar_data');
    const reactivosDataInput = document.getElementById('reactivos_usar_data');
    const pasosContainer = document.getElementById('pasos_container');
    const preguntasContainer = document.getElementById('preguntas_container');
    const addPasoBtn = document.getElementById('add_paso');
    const addPreguntaBtn = document.getElementById('add_pregunta');
    const formFicha = document.getElementById('formFicha');
    const descargarPdfBtn = document.getElementById('descargar_pdf_btn');

    // Contadores para asegurar numeración correcta al añadir/remover.
    // Se inicializan a 0 y se incrementan antes de usar, así el primer item es '1'.
    let pasoCurrentCount = 0;
    let preguntaCurrentCount = 0;

    // Helper para escapar HTML en JavaScript
    function htmlspecialchars(str) {
        if (typeof str !== 'string') return str;
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // Función para formatear un array de items (materiales/reactivos) para el textarea
    const formatItemsForTextarea = (items) => {
        if (!Array.isArray(items)) return '';
        return items.map(item => {
            // Asegúrate de que cantidad sea un número antes de toFixed
            const cantidad = parseFloat(item.cantidad);
            return `${htmlspecialchars(item.nombre)} (Cantidad: ${isNaN(cantidad) ? 'N/A' : cantidad.toFixed(2)})`;
        }).join('\n');
    };

    // Función para poblar dinámicamente los pasos del procedimiento
    const populateProcedimiento = (pasosArray) => {
        console.log("populateProcedimiento llamado. pasosArray:", pasosArray);
        pasosContainer.innerHTML = ''; // Limpiar pasos existentes
        pasoCurrentCount = 0; // Reiniciar contador de pasos
        console.log("Paso count reset a:", pasoCurrentCount);
        if (!Array.isArray(pasosArray) || pasosArray.length === 0) {
            // Si no hay pasos, añadir 2 vacíos por defecto
            for (let i = 0; i < 2; i++) {
                addPasoInput('');
            }
        } else {
            pasosArray.forEach(paso => addPasoInput(paso));
        }
    };

    // Función para poblar dinámicamente las preguntas del reporte
    const populatePreguntas = (preguntasArray) => {
        console.log("populatePreguntas llamado. preguntasArray:", preguntasArray);
        preguntasContainer.innerHTML = ''; // Limpiar preguntas existentes
        preguntaCurrentCount = 0; // Reiniciar contador de preguntas
        console.log("Pregunta count reset a:", preguntaCurrentCount);
        if (!Array.isArray(preguntasArray) || preguntasArray.length === 0) {
            // Si no hay preguntas, añadir 2 vacías por defecto
            for (let i = 0; i < 2; i++) {
                addPreguntaInput('');
            }
        } else {
            preguntasArray.forEach(pregunta => addPreguntaInput(pregunta));
        }
    };

    // Añadir un input/textarea para un paso
    const addPasoInput = (value = '') => {
        pasoCurrentCount++;
        const div = document.createElement('div');
        div.className = 'ml-4 flex items-center mb-2'; 
        div.innerHTML = `
            <label for="paso_${pasoCurrentCount}" class="block mb-1 font-semibold text-sm text-gray-600 w-20 flex-shrink-0">Paso ${pasoCurrentCount}:</label>
            <textarea name="paso[]" id="paso_${pasoCurrentCount}" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm flex-grow mr-2">${htmlspecialchars(value)}</textarea>
            <button type="button" class="remove-paso text-red-500 hover:text-red-700 text-lg" title="Eliminar paso">
                <i class="fas fa-minus-circle"></i>
            </button>
        `;
        pasosContainer.appendChild(div);
        div.querySelector('.remove-paso').addEventListener('click', () => {
            div.remove();
            reindexPasos(); 
        });
    };

    // Re-indexar los números de paso después de eliminar
    const reindexPasos = () => {
        const pasoLabels = pasosContainer.querySelectorAll('label[for^="paso_"]');
        const pasoTextareas = pasosContainer.querySelectorAll('textarea[name="paso[]"]');
        pasoCurrentCount = 0; // Reiniciar para la re-indexación
        pasoLabels.forEach((label, index) => {
            pasoCurrentCount++;
            label.textContent = `Paso ${pasoCurrentCount}:`;
            label.setAttribute('for', `paso_${pasoCurrentCount}`);
            pasoTextareas[index].id = `paso_${pasoCurrentCount}`;
        });
    };

    // Añadir un input para una pregunta
    const addPreguntaInput = (value = '') => {
        preguntaCurrentCount++;
        const div = document.createElement('div');
        div.className = 'flex items-center mb-2'; 
        div.innerHTML = `
            <label for="pregunta_${preguntaCurrentCount}" class="block mb-1 font-semibold text-sm text-gray-600 w-24 flex-shrink-0">Pregunta ${preguntaCurrentCount}:</label>
            <input type="text" name="pregunta_reporte[]" id="pregunta_${preguntaCurrentCount}" value="${htmlspecialchars(value)}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm flex-grow mr-2">
            <button type="button" class="remove-pregunta text-red-500 hover:text-red-700 text-lg" title="Eliminar pregunta">
                <i class="fas fa-minus-circle"></i>
            </button>
        `;
        preguntasContainer.appendChild(div);
        div.querySelector('.remove-pregunta').addEventListener('click', () => {
            div.remove();
            reindexPreguntas(); 
        });
    };

    // Re-indexar los números de pregunta después de eliminar
    const reindexPreguntas = () => {
        const preguntaLabels = preguntasContainer.querySelectorAll('label[for^="pregunta_"]');
        const preguntaInputs = preguntasContainer.querySelectorAll('input[name="pregunta_reporte[]"]');
        preguntaCurrentCount = 0; // Reiniciar para la re-indexación
        preguntaLabels.forEach((label, index) => {
            preguntaCurrentCount++;
            label.textContent = `Pregunta ${preguntaCurrentCount}:`;
            label.setAttribute('for', `pregunta_${preguntaCurrentCount}`);
            preguntaInputs[index].id = `pregunta_${preguntaCurrentCount}`;
        });
    };

    // Event Listeners para añadir pasos/preguntas
    addPasoBtn.addEventListener('click', () => addPasoInput());
    addPreguntaBtn.addEventListener('click', () => addPreguntaInput());

    // Event Listener para cambio de clase
    selectClase.addEventListener('change', function () {
        const idClase = this.value;
        if (!idClase) {
            // Limpiar todos los campos si no se selecciona ninguna clase
            idFichaHidden.value = '';
            tituloInput.value = '';
            objetivoTextarea.value = '';
            materialesTextarea.value = '';
            reactivosTextarea.value = '';
            materialesDataInput.value = '[]';
            reactivosDataInput.value = '[]';
            populateProcedimiento([]); // Reset a 2 pasos vacíos
            populatePreguntas([]);     // Reset a 2 preguntas vacías
            return;
        }

        fetch(`<?php echo $baseUrl; ?>index.php?c=Ficha&a=obtenerDatosClaseAjax&id_clase=${idClase}`)
            .then(response => {
                if (!response.ok) {
                    // Si la respuesta no es OK (ej. 400, 500), lanzar un error
                    throw new Error(`Error de red o servidor: ${response.status} ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log("Datos desde AJAX:", data);

                // Asigna el ID de la ficha (si existe) o lo deja vacío
                idFichaHidden.value = data.id_ficha || '';

                // Poblar materiales y reactivos
                materialesTextarea.value = formatItemsForTextarea(data.materiales);
                reactivosTextarea.value = formatItemsForTextarea(data.reactivos);

                // Almacenar los datos originales de materiales y reactivos en inputs ocultos como JSON
                // Esto es crucial para que el backend tenga el formato correcto de array de objetos
                materialesDataInput.value = JSON.stringify(data.materiales);
                reactivosDataInput.value = JSON.stringify(data.reactivos);


                if (data.tipo === 'ficha_existente') {
                    // Si existe una ficha, poblar todos los campos de la ficha
                    tituloInput.value = data.titulo || '';
                    objetivoTextarea.value = data.objetivo || '';
                    // Procedimiento ya es un array desde el backend
                    populateProcedimiento(data.procedimiento || []); 
                    populatePreguntas(data.preguntas || []); 
                } else { // tipo === 'clase_nueva'
                    // Si no existe una ficha, limpiar campos de ficha y establecer valores por defecto
                    tituloInput.value = '';
                    objetivoTextarea.value = '';
                    populateProcedimiento([]); // 2 pasos vacíos
                    populatePreguntas([]);     // 2 preguntas vacías
                }
            })
            .catch(error => {
                console.error("Error AJAX:", error);
                alert("Hubo un error al cargar los datos de la clase/ficha: " + error.message);
                // Opcional: Limpiar el formulario si ocurre un error
                idFichaHidden.value = '';
                tituloInput.value = '';
                objetivoTextarea.value = '';
                materialesTextarea.value = '';
                reactivosTextarea.value = '';
                materialesDataInput.value = '[]';
                reactivosDataInput.value = '[]';
                populateProcedimiento([]);
                populatePreguntas([]);
            });
    });

    // Manejar el envío del formulario para guardar/actualizar
    formFicha.addEventListener('submit', function(event) {
        event.preventDefault(); // Evitar el envío estándar del formulario

        // Obtener los valores actuales de los pasos y preguntas
        const pasos = Array.from(pasosContainer.querySelectorAll('textarea[name="paso[]"]')).map(el => el.value);
        console.log("Pasos a enviar:", pasos);
        const preguntas = Array.from(preguntasContainer.querySelectorAll('input[name="pregunta_reporte[]"]')).map(el => el.value);

        // Crear un FormData para enviar los datos, incluyendo los arrays convertidos
        const formData = new FormData(this);
        // Ahora, procedimiento_pasos y pregunta_reporte se envían como JSON strings
        formData.set('procedimiento_pasos', JSON.stringify(pasos)); 
        formData.set('pregunta_reporte', JSON.stringify(preguntas)); 

        // Depuración: muestra lo que se va a enviar
        console.log("Procedimiento a enviar:", JSON.stringify(pasos));


        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                // Si la respuesta no es OK (ej. 400, 500), intentar leer el mensaje de error del servidor
                return response.json().then(errData => {
                    throw new Error(errData.message || `Error del servidor: ${response.status}`);
                }).catch(() => {
                    throw new Error(`Error de red o servidor: ${response.status} ${response.statusText}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Si se guardó una nueva ficha, es posible que quieras actualizar el id_ficha_hidden
                // para permitir futuras actualizaciones sin recargar.
                // Sin embargo, por simplicidad, puedes optar por recargar la página
                location.reload(); 
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => {
            console.error('Error al guardar la ficha:', error);
            alert('Hubo un error al intentar guardar la ficha: ' + error.message);
        });
    });

    

    // Funcionalidad para descargar PDF (requiere implementación en backend)
    descargarPdfBtn.addEventListener('click', function() {
    const idClase = selectClase.value; // Ya no lo usaremos para el PDF directamente
    const idFicha = idFichaHidden.value; // Obtener el ID de la ficha actual

    if (!idFicha) {
        alert("Por favor, guarde la ficha primero antes de descargarla.");
        return;
    }

    // Redirigir a un controlador/acción que genere el PDF
    // Asegúrate de que el URL sea correcto para tu enrutamiento
    window.open(`<?php echo $baseUrl; ?>index.php?c=Ficha&a=generarPdf&id_ficha=${idFicha}`, '_blank');
});



    // Llama al evento 'change' en la carga inicial si ya hay una clase seleccionada (ej: después de un error de envío)
    if (selectClase.value) {
        selectClase.dispatchEvent(new Event('change'));
    } else {
        // Inicializa los pasos y preguntas al cargar la página si no hay una clase preseleccionada
        populateProcedimiento([]);
        populatePreguntas([]);
    }
});
</script>

<?php include 'partials/footer.php'; ?>