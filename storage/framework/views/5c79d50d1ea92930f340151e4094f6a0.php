<?php $__env->startSection('title', 'Estadísticas - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item active">Estadísticas</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-chart-bar text-success me-2"></i>
                Estadísticas de Reciclaje
            </h2>
            <p class="text-muted">Visualiza tu progreso y contribución al medio ambiente.</p>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Por tipo de residuo</h5>
                </div>
                <div class="card-body">
                    <?php if($estadisticas['por_tipo_residuo']->count() > 0): ?>
                        <canvas id="chart-tipo" height="250"></canvas>
                        <div class="mt-3 small text-muted">
                            <?php $__currentLoopData = $estadisticas['por_tipo_residuo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="d-inline-block me-3">
                                    <span class="badge rounded-pill me-1" style="background: <?php echo e([
                                        '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1',
                                        '#fd7e14', '#20c997', '#e83e8c', '#6610f2', '#007bff'
                                    ][$loop->index % 10]); ?>;">&nbsp;</span>
                                    <?php echo e($item->nombre ?? 'N/A'); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-chart-pie fa-3x mb-3"></i>
                            <p>Aún no hay datos para mostrar</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Reciclajes por mes</h5>
                </div>
                <div class="card-body">
                    <?php if($estadisticas['por_mes']->count() > 0): ?>
                        <canvas id="chart-mes" height="250"></canvas>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                            <p>Aún no hay datos para mostrar</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Ranking general</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4 text-center">
                            <div class="display-1 fw-bold text-success"><?php echo e($estadisticas['ranking']['posicion']); ?></div>
                            <p class="text-muted mb-0">de <?php echo e($estadisticas['ranking']['total_usuarios']); ?> usuarios</p>
                            <span class="badge bg-success fs-6 mt-2">
                                <i class="fas fa-star me-1"></i><?php echo e(Auth::user()->puntos_bienestar); ?> pts
                            </span>
                        </div>
                        <div class="col-md-8">
                            <?php if(count($estadisticas['ranking']['top10']) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Usuario</th>
                                                <th class="text-end">Puntos</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $estadisticas['ranking']['top10']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="<?php echo e($usr['nombre'] === Auth::user()->nombre ? 'table-success fw-bold' : ''); ?>">
                                                <td><?php echo e($index + 1); ?></td>
                                                <td>
                                                    <i class="fas fa-user-circle me-1"></i>
                                                    <?php echo e($usr['nombre']); ?>

                                                    <?php if($usr['nombre'] === Auth::user()->nombre): ?>
                                                        <span class="badge bg-success ms-1">Tú</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end"><?php echo e(number_format($usr['puntos'])); ?></td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if($estadisticas['por_tipo_residuo']->count() > 0): ?>
        new Chart(document.getElementById('chart-tipo'), {
            type: 'pie',
            data: {
                labels: [
                    <?php $__currentLoopData = $estadisticas['por_tipo_residuo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        '<?php echo e($item->nombre ?? "N/A"); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ],
                datasets: [{
                    data: [
                        <?php $__currentLoopData = $estadisticas['por_tipo_residuo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($item->total); ?>,
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    ],
                    backgroundColor: [
                        '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1',
                        '#fd7e14', '#20c997', '#e83e8c', '#6610f2', '#007bff'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    <?php endif; ?>

    <?php if($estadisticas['por_mes']->count() > 0): ?>
        new Chart(document.getElementById('chart-mes'), {
            type: 'bar',
            data: {
                labels: [
                    <?php $__currentLoopData = $estadisticas['por_mes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        '<?php echo e($item->mes ? \Carbon\Carbon::createFromFormat('Y-m', $item->mes)->format('M') : 'Sin datos'); ?> <?php echo e($item->anio); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ],
                datasets: [
                    {
                        label: 'Reciclajes',
                        data: [
                            <?php $__currentLoopData = $estadisticas['por_mes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($item->total); ?>,
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        ],
                        backgroundColor: '#28a745',
                        borderRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Puntos',
                        data: [
                            <?php $__currentLoopData = $estadisticas['por_mes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($item->puntos); ?>,
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        ],
                        backgroundColor: '#ffc107',
                        borderRadius: 6,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Reciclajes' },
                        position: 'left'
                    },
                    y1: {
                        beginAtZero: true,
                        title: { display: true, text: 'Puntos' },
                        position: 'right',
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/clasificacion/estadisticas.blade.php ENDPATH**/ ?>