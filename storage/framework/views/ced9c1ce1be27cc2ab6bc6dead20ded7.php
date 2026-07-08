<?php $__env->startSection('page-title', 'Dashboard Admin'); ?>

<?php $__env->startSection('title', 'Panel de Administración - Recigestor'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h2 class="mb-0">
                        <i class="fas fa-crown me-2"></i>
                        <?php echo e($mensajeBienvenida); ?>

                    </h2>
                    <p class="mb-0 mt-2 opacity-75">Panel de Administración</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-recycle fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold"><?php echo e($totalReciclajes); ?></h3>
                    <p class="text-muted mb-0">Total Reciclajes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold"><?php echo e($totalPuntos); ?></h3>
                    <p class="text-muted mb-0">Puntos Entregados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold"><?php echo e($totalUsuarios); ?></h3>
                    <p class="text-muted mb-0">Usuarios Activos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold"><?php echo e($tasaClasificacion); ?>%</h3>
                    <p class="text-muted mb-0">Clasificación Exitosa</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tendencia de Reciclajes</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTendencia" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Por Caneca</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartCanecas" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Por Tipo de Residuo</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartResiduos" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Top 5 Usuarios</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartUsuarios" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Últimos Reciclajes</h5>
            <a href="<?php echo e(route('admin.historial.index')); ?>" class="btn btn-sm btn-outline-primary">Ver todos</a>
        </div>
        <div class="card-body p-0">
            <?php if($ultimosReciclajes->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th>Residuo</th>
                                <th>Caneca</th>
                                <th>Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $ultimosReciclajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><small><?php echo e($registro->fecha->format('d/m/Y H:i')); ?></small></td>
                                <td><?php echo e($registro->usuario->nombre ?? 'N/A'); ?></td>
                                <td><?php echo e($registro->tipoResiduo->nombre ?? 'N/A'); ?></td>
                                <td>
                                    <?php $color = $registro->contenedor->color ?? 'secondary'; ?>
                                    <span class="badge bg-<?php echo e($color === 'blanco' ? 'light text-dark border' : ($color === 'verde' ? 'success' : 'dark')); ?>">
                                        <?php echo e(ucfirst($color)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($registro->puntos_obtenidos > 0): ?>
                                        <span class="badge bg-warning text-dark">+<?php echo e($registro->puntos_obtenidos); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No hay reciclajes registrados aún</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tendencia
    new Chart(document.getElementById('chartTendencia'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($tendenciaMeses); ?>,
            datasets: [{
                label: 'Reciclajes',
                data: <?php echo json_encode($tendenciaValores); ?>,
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Canecas
    new Chart(document.getElementById('chartCanecas'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($canecasNombres); ?>,
            datasets: [{
                data: <?php echo json_encode($canecasValores); ?>,
                backgroundColor: ['#ffffff', '#198754', '#343a40'],
                borderColor: ['#dee2e6', '#198754', '#343a40'],
                borderWidth: 2
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Residuos
    new Chart(document.getElementById('chartResiduos'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($residuosNombres); ?>,
            datasets: [{
                label: 'Depósitos',
                data: <?php echo json_encode($residuosValores); ?>,
                backgroundColor: '#198754'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y' }
    });

    // Usuarios top
    new Chart(document.getElementById('chartUsuarios'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($usuariosNombres); ?>,
            datasets: [{
                label: 'Puntos',
                data: <?php echo json_encode($usuariosPuntos); ?>,
                backgroundColor: '#ffc107'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>