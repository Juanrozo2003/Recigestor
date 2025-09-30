@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Estadísticas de Residuos Registrados</h2>
    <div class="row">
        <div class="col-md-12">
            <canvas id="residuosChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('residuosChart').getContext('2d');
    const residuosChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Botellas de vidrio', 'Botellas de plástico', 'Papel', 'Cartón', 'Otros'],
            datasets: [{
                label: 'Cantidad de Residuos',
                data: [{{ $vidrio }}, {{ $plastico }}, {{ $papel }}, {{ $carton }}, {{ $otros }}],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(153, 102, 255, 1)'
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
@endsection