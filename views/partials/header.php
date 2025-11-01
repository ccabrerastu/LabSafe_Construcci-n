<?php


$baseUrl = "/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>LABSAFE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        width: 100%;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    #content-wrapper {
        flex: 1;
    }

    /* Ajustamos el footer */
    footer {
        width: 100vw;
        margin: 0;
        padding: 0;
    }

    /* Aseguramos que el header no genere espacios laterales */
    header {
        width: 100vw;
    }
</style>

</head>
<body class="bg-gray-100 font-sans">

    <aside id="sidebar" class="w-64 bg-gradient-to-b from-gray-800 to-gray-900 text-white min-h-screen p-6 space-y-5 transition-transform duration-300 fixed left-0 top-0 transform -translate-x-full z-30 shadow-lg">
        <h4 class="text-2xl font-bold border-b border-gray-700 pb-2 mb-4">Menú</h4>
        <a href="<?php echo $baseUrl; ?>index.php?c=Reactivo&a=index" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">🔬 Gestionar Reactivos</a>
        <a href="<?php echo $baseUrl; ?>index.php?c=Material&a=index" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">📦 Gestionar Materiales</a>
        <a href="<?php echo $baseUrl; ?>index.php?c=Clase&a=clasesRegistradas" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">📝 Registro de Clases</a>
        <a href="/index.php?c=Usuario&a=gestionarUsuarios" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">👥 Gestionar Usuario</a>
        <a href="<?php echo $baseUrl; ?>index.php?c=Solicitud&a=index2" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">📨 Solicitudes</a>
        <a href="<?php echo $baseUrl; ?>index.php?c=Reporte&a=index" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">📊 Reportes</a>
        <?php
        // Solo muestra esta opción si el usuario es el super administrador
        if (isset($_SESSION['codigo_institucional']) && $_SESSION['codigo_institucional'] === '212324'): ?>
            <a href="<?php echo $baseUrl; ?>index.php?c=Fuente&a=index" class="block py-2 px-4 rounded-md hover:bg-gray-700 transition">🌐 Gestionar Fuentes</a>
        <?php endif; ?>
    </aside> 

    <header id="header" class="bg-white p-4 shadow-md flex items-center justify-between fixed top-0 left-0 w-full z-20 transition-all duration-300 border-b border-gray-200">
        <div class="flex items-center space-x-3">
            <button id="hamburger-btn" class="text-gray-600 focus:outline-none p-2 rounded-md hover:bg-gray-100" title="Abrir menú">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <a href="#" onclick="history.back(); return false;" title="Atrás" class="p-2 rounded-md hover:bg-gray-100">
                <img src="<?php echo $baseUrl; ?>assets/imagenes/atras.png" alt="Atrás" class="h-6 w-6" />
            </a>
        </div>

        <a href="index.php?c=Dashboard&a=index" id="logo-link-header" class="flex justify-center">
            <img src="<?php echo $baseUrl; ?>assets/imagenes/logo.png" alt="Logo LABSAFE" class="h-10" />
        </a>

        <a href="<?php echo $baseUrl; ?>index.php?c=Login&a=logout" id="logout-link-header"
           class="bg-red-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-red-500 transition shadow-md">
            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
        </a>
    </header>

    <div id="content-wrapper" class="pt-24 transition-all duration-300 min-h-screen">
        <main class="flex-grow p-4 md:p-8">
<script>
    const menuBtn = document.getElementById('hamburger-btn');
    const sidebar = document.getElementById('sidebar');
    const header = document.getElementById('header'); 
    const contentWrapper = document.getElementById('content-wrapper');

    if (menuBtn && sidebar && header && contentWrapper) {
        menuBtn.addEventListener('click', () => {
          
            sidebar.classList.toggle('-translate-x-full');
           
            header.classList.toggle('md:ml-64');
           
            contentWrapper.classList.toggle('md:ml-64');
            
            header.classList.toggle('header-shifted');
        });

        
        if (window.innerWidth < 768) {
            sidebar.classList.add('-translate-x-full');
            header.classList.remove('md:ml-64', 'header-shifted'); 
            contentWrapper.classList.remove('md:ml-64');
        } else {
            
            if (sidebar.classList.contains('-translate-x-full')) {
                 header.classList.remove('md:ml-64', 'header-shifted');
                 contentWrapper.classList.remove('md:ml-64');
            } else {
                 header.classList.add('md:ml-64', 'header-shifted');
                 contentWrapper.classList.add('md:ml-64');
            }
        }
    } else {
        console.error("Error JS: Faltan elementos (hamburger-btn, sidebar, header, content-wrapper). Verifica IDs.");
    }
</script>