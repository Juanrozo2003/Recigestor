<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recigestor - Futurista</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Estilos personalizados --}}
    <link rel="stylesheet" href="{{ asset('css/styles2.css') }}">
</head>
<body class="bg-dark text-light">

    <header class="text-center py-5">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">♻️ Recigestor</h1>
        <p class="lead animate__animated animate__fadeInUp">Tecnología y sostenibilidad para un planeta mejor</p>
    </header>

    {{-- CARRUSEL --}}
    <div id="ecoCarousel" class="carousel slide container mb-5" data-bs-ride="carousel">
        <div class="carousel-inner rounded shadow">
            <div class="carousel-item active">
                <img src="{{ asset('images/carrusel1.jpg') }}" class="d-block w-100" alt="Reciclaje 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Transforma tus residuos</h5>
                    <p>Contribuye al cambio desde casa.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/carrusel2.jpg') }}" class="d-block w-100" alt="Reciclaje 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Clasifica inteligentemente</h5>
                    <p>Recigestor te guía paso a paso.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/carrusel3.jpg') }}" class="d-block w-100" alt="Reciclaje 3">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Futuro sostenible</h5>
                    <p>Educación ambiental con tecnología.</p>
                </div>
            </div>
             <div class="carousel-item">
                <img src="{{ asset('images/carrusel4.jpg') }}" class="d-block w-100" alt="Reciclaje 4">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Futuro sostenible</h5>
                    <p>Educación ambiental con tecnología.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#ecoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#ecoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{-- BOTONES --}}
    <section class="text-center mb-5">
        <a href="{{ route('login') }}" class="btn btn-success btn-lg mx-2 glow-on-hover">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="btn btn-outline-info btn-lg mx-2 glow-on-hover">Registrarse</a>
    </section>

    {{-- PIE DE PÁGINA --}}
    <footer class="text-center py-4 bg-success text-white">
        <p>&copy; 2024 Recigestor - Todos los derechos reservados</p>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
