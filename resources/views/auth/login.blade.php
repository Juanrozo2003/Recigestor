<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Recigestor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Fuente opcional (si quieres más estilo) -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/styles2.css') }}">

</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6">
        <div class="card shadow">
            <h3 class="text-center mb-4">Iniciar Sesión</h3>
            <form id="login-form">
                @csrf
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-green w-100 btn-animated">Iniciar Sesión</button>
            </form>
            <p class="text-center mt-3">
                ¿No tienes una cuenta?
                <a href="{{ url('/register') }}" class="link-green">Regístrate aquí</a>
            </p>
            <div class="text-center mt-3">
                    <a href="/" class="btn-custom btn-animated me-2">Volver al inicio</a>
                </div>
        </div>
    </div>
</div>

<!-- Login AJAX + SweetAlert -->
<script>
    const form = document.getElementById('login-form');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch("{{ route('login.submit') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': formData.get('_token')
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    title: data.message,
                    icon: 'success',
                    confirmButtonText: 'Continuar'
                }).then(() => {
                    window.location.href = data.redirect;
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    confirmButtonText: 'Intentar de nuevo'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error inesperado',
                text: 'Intenta más tarde.',
                icon: 'error',
            });
        });
    });
</script>
</body>
</html>
