<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AUNAR Residuos</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Bienvenido al Dashboard de Gestión de Residuos</h1>
        <p>Aquí puedes ver tu historial de residuos registrados y tus puntos acumulados.</p>

        <div class="row">
            <div class="col-md-12">
                <h2>Historial de Residuos Registrados</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tipo de Residuo</th>
                            <th>Fecha y Hora</th>
                            <th>Puntos Asignados</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($residuos as $residuo)
                            <tr>
                                <td>{{ $residuo->tipo }}</td>
                                <td>{{ $residuo->created_at }}</td>
                                <td>{{ $residuo->puntos }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h2>Estadísticas de Puntos</h2>
                <canvas id="puntosChart"></canvas>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <a href="{{ route('residuos.create') }}" class="btn btn-primary mt-3">Registrar Residuos</a>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('puntosChart').getContext('2d');
        const puntosChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Botellas de vidrio', 'Botellas de plástico', 'Papel', 'Cartón', 'Otros'],
                datasets: [{
                    label: 'Puntos Acumulados',
                    data: [{{ $puntosVidrio }}, {{ $puntosPlastico }}, {{ $puntosPapel }}, {{ $puntosCarton }}, {{ $puntosOtros }}],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(255, 206, 86, 0.2)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>