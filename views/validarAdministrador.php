<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Rq. Funcional 01 Iniciar Sesion, Camila, 16/09/25, en esta vista el usuario admin debe ingresar el codigo 
// que llegó a su correo


// Obtener valores desde la sesión
$nombre = $_SESSION['nombre'] ?? 'Usuario';
$correo = $_SESSION['correo'] ?? 'correo@institucional.com';
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LABSAFE - Validar Código</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-white min-h-screen flex items-center justify-center px-4">

    <div class="bg-white p-10 rounded-3xl shadow-2xl flex flex-col md:flex-row gap-10 w-full max-w-5xl">

        <!-- Izquierda: Logo y dibujo -->
        <div class="flex flex-col items-center justify-center md:w-1/2 text-center space-y-6">
            <img src="/assets/imagenes/logo.png" alt="Logo Universidad" class="w-32 md:w-40 drop-shadow-md">
            <img src="/assets/imagenes/laboratorio.png" alt="Imagen laboratorio" class="w-3/4 max-w-sm rounded-xl shadow-md">
            <p class="text-gray-600 text-sm italic">Verificación de acceso seguro</p>
        </div>

        <!-- Derecha: Formulario -->
        <form action="/index.php?c=Login&a=validarCodigo" method="post" class="md:w-1/2 space-y-6">
            <h1 class="text-3xl font-extrabold text-center text-blue-700 drop-shadow-sm">LABSAFE</h1>

            <!-- Mensaje de bienvenida -->
            <div class="text-center space-y-1">
                <p class="text-lg font-semibold text-gray-800">Hola, <?= htmlspecialchars($nombre) ?> 👋</p>
                <p class="text-sm text-gray-600">Se envió un código de verificación a <br><span class="font-medium text-blue-700"><?= htmlspecialchars($correo) ?></span></p>
            </div>

            <!-- Campo para ingresar el código -->
            <div>
                <label for="codigo_verificacion" class="block mb-1 font-medium text-gray-700">Código de verificación</label>
                <input type="text" name="codigo_verificacion" id="codigo_verificacion"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Ingresa tu código" required>
            </div>

            <!-- Error -->
            <?php if (!empty($error)): ?>
                <div class="text-red-600 font-semibold text-center"><?= $error ?></div>
            <?php endif; ?>

            <!-- Botón -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-all shadow-md flex items-center justify-center gap-2">
                Validar Código
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </button>
        </form>
    </div>

</body>
</html>
