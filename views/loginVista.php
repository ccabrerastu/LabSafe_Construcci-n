<!-- Rq Funcional 01 "iniciar sesión", Camila, 16/09/25 -->
 <!-- Esta vista de login permite al usuario ingresar sus datos y los campos enviarán las credenciales mediante post -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LABSAFE</title>

    <!-- Carga de TailwindCSS para estilos rápidos y responsivos -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Script de Google reCAPTCHA para proteger el formulario contra bots -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-white min-h-screen flex items-center justify-center px-4">

    <!--Contenedor principal del formulario y la sección de presentación -->
    <div class="bg-white p-10 rounded-3xl shadow-2xl flex flex-col md:flex-row gap-10 w-full max-w-5xl">

        <!-- Sección izquierda: logo e imagen representativa del laboratorio -->
        <div class="flex flex-col items-center justify-center md:w-1/2 text-center space-y-6">
            <img src="/assets/imagenes/logo.png" alt="Logo Universidad" class="w-32 md:w-40 drop-shadow-md">
            <img src="/assets/imagenes/laboratorio.png" alt="Imagen laboratorio" class="w-3/4 max-w-sm rounded-xl shadow-md">
            <p class="text-gray-600 text-sm italic">Bienvenido al sistema de seguridad de laboratorios</p>
        </div>

        <!--  Formulario de autenticación -->
        <form action="index.php?c=Login&a=autenticar" method="post" class="md:w-1/2 space-y-6">
            <h1 class="text-4xl font-extrabold text-center text-blue-700 drop-shadow-sm">LABSAFE</h1>

            <!-- Campo de usuario -->
            <div>
                <label for="codigo_institucional" class="block mb-1 font-medium text-gray-700">Usuario</label>
                <input type="text" name="codigo_institucional" id="codigo_institucional"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Código institucional" required>
            </div>

            <!-- Campo de contraseña -->
            <div>
                <label for="clave" class="block mb-1 font-medium text-gray-700">Contraseña</label>
                <input type="password" name="clave" id="clave"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="••••••••" required>
            </div>

            <!-- Captcha de Google para validación -->
            <div class="flex justify-center">
                <div class="g-recaptcha" data-sitekey="6Ld-zKwrAAAAAI7UfNby83lwnJESvWUzczptxFo9"></div>
            </div>

            <!-- Mostrar errores si existen -->
            <?php if (!empty($error)): ?>
                <div class="text-red-600 font-semibold text-center"><?= $error ?></div>
            <?php endif; ?>

            <!-- Botón de envío con icono -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-all shadow-md flex items-center justify-center gap-2">
                Ingresar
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
