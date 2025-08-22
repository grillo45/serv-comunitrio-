<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenido</title>

    <!-- Enlace a la CDN de Tailwind CSS para un diseño moderno -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Enlace a la fuente de Google Fonts con estilo robótico -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* Estilo para el cuerpo y la fuente robótica */
        body {
            font-family: 'Orbitron', sans-serif;
        }

        /* Efecto de brillo para el reloj */
        #clock {
            text-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00;
        }

        /* Estilo para el contenedor octogonal más grande */
        .octagonal-container {
            /* Define una forma de octágono para el contenedor con más espacio */
            clip-path: polygon(15% 0%, 85% 0%, 100% 15%, 100% 85%, 85% 100%, 15% 100%, 0% 85%, 0% 15%);
            background: rgba(43, 46, 55, 0.75); /* Fondo gris oscuro semi-transparente */
            border: 1px solid #3d424b;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            backdrop-filter: blur(8px);
        }
    </style>
</head>
<body class="bg-gray-950 text-white min-h-screen flex items-center justify-center">
    <!-- Se aplica la nueva clase para la forma octogonal -->
    <div class="octagonal-container p-8">
        <div class="text-center">
            <!-- Título de la página -->
            <h1 class="text-5xl font-bold mb-4 text-cyan-400">¡Bienvenido!</h1>
            <p class="text-lg text-gray-400 mb-8">El sistema está listo para comenzar.</p>

            <!-- Contenedor del reloj y la fecha -->
            <div class="bg-gray-900 bg-opacity-50 p-6 rounded-2xl mb-8 border border-gray-600">
                <div class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-widest text-lime-400" id="clock"></div>
                <div class="text-lg sm:text-xl text-gray-500 mt-2" id="date"></div>
            </div>

            <!-- Botón para iniciar sesión -->
            <a href="{{ route('login') }}" class="inline-block px-8 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-semibold rounded-full shadow-lg transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-opacity-50">
                Iniciar Sesión
            </a>

            <!-- Texto de derechos de autor -->
            <p class="mt-8 text-sm text-gray-500">
                Reservado los derechos de autor de
            </p>
        </div>
    </div>

    <!-- Script de JavaScript para el reloj -->
    <script>
        // Función para actualizar el reloj y la fecha
        function updateClockAndDate() {
            const now = new Date();

            // Formato del reloj (HH:MM:SS)
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;

            // Formato de la fecha (Día, Mes, Año)
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date').textContent = now.toLocaleDateString('es-ES', options);
        }

        // Llama a la función una vez al inicio y luego cada segundo
        updateClockAndDate();
        setInterval(updateClockAndDate, 1000);
    </script>
</body>
</html>
