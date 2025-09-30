<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Recigestor')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="{{ asset('css/styles2.css') }}">

    <style>
        /* Header + Footer background degradado coherente con el tema */
        header {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: #e0f7fa;
        }

        footer {
            background: linear-gradient(to right, #203a43, #2c5364);
            color: #e0f7fa;
        }

        /* Header */
        header .logo-title {
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            flex-grow: 1;
        }

        header img {
            height: 42px;
        }

        /* Footer */
        footer p {
            margin: 4px 0;
            font-size: 0.9rem;
        }

        footer .socials span {
            margin: 0 8px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 576px) {
            header .logo-title {
                font-size: 1.2rem;
            }

            header img {
                height: 36px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- HEADER Mejorado -->
    <header class="shadow-sm py-2">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Logo -->
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Recigestor Logo">
            </a>

            <!-- Título -->
            <div class="logo-title text-white">
                Recigestor
            </div>

            <!-- Placeholder para balancear -->
            <div style="width: 42px;"></div>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER Mejorado -->
    <footer class="text-center py-3 mt-auto">
        <div class="container">
            <p>Síguenos en redes sociales</p>
            <div class="socials">
                <span>📘 FB</span>
                <span>📸 IG</span>
                <span>🐦 TW</span>
            </div>
            <p>&copy; 2024 Recigestor. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
