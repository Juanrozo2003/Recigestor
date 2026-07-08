<?php $__env->startSection('title', 'Historial de Reciclaje - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item active">Historial</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-history text-success me-2"></i>
                Historial de Reciclaje
            </h2>
            <p class="text-muted">Todos tus reciclajes registrados.</p>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-success mb-2">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3 class="fw-bold mb-0"><?php echo e($estadisticas['total_reciclajes']); ?></h3>
                    <p class="text-muted mb-0">Total reciclajes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-warning mb-2">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="fw-bold mb-0"><?php echo e(number_format($estadisticas['total_puntos_ganados'])); ?></h3>
                    <p class="text-muted mb-0">Puntos ganados</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-info mb-2">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="fw-bold mb-0"><?php echo e($estadisticas['total_depositos']); ?></h3>
                    <p class="text-muted mb-0">Total depósitos</p>
                </div>
            </div>
        </div>
    </div>

    
    <?php if($estadisticas['promedio_diario'] > 0): ?>
    <div class="alert alert-info d-flex align-items-center mb-4">
        <i class="fas fa-chart-line me-3 fa-lg"></i>
        <div>
            <strong>Promedio diario:</strong>
            <?php echo e(number_format($estadisticas['promedio_diario'], 2)); ?> puntos/día
        </div>
    </div>
    <?php endif; ?>

    
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Registros</h5>
            <span class="badge bg-light text-dark"><?php echo e($registros->total()); ?> registros</span>
        </div>
        <div class="card-body p-0">
            <?php if($registros->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Residuo</th>
                                <th>Caneca</th>
                                <th>Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="align-middle">
                                    <small><?php echo e($registro->fecha->format('d/m/Y H:i')); ?></small>
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold"><?php echo e($registro->tipoResiduo->nombre ?? 'N/A'); ?></span>
                                </td>
                                <td class="align-middle">
                                    <?php if($registro->contenedor): ?>
                                        <?php $color = $registro->contenedor->color ?? 'secondary'; ?>
                                        <span class="badge bg-<?php echo e(match($color) {
                                            'blanco' => 'light text-dark border',
                                            'verde' => 'success',
                                            'negro' => 'dark',
                                            default => 'secondary'
                                        }); ?>">
                                            <i class="fas fa-trash me-1"></i>
                                            <?php echo e($registro->contenedor->colorNombre ?? ucfirst($color)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Punto especial
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i>+<?php echo e($registro->puntos_obtenidos); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <?php echo e($registros->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Aún no has realizado ningún reciclaje</h5>
                    <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-success mt-2">
                        <i class="fas fa-camera me-2"></i>Clasificar residuo
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/clasificacion/historial.blade.php ENDPATH**/ ?>