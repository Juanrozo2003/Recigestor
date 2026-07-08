


<?php $__env->startSection('title', 'Dashboard - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('welcome')): ?>
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-party-horn me-2"></i> 
            ¡Gracias por unirte! Has recibido <strong><?php echo e(session('puntos_iniciales', 100)); ?> puntos</strong> de bienvenida.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4 bg-gradient-success text-white border-0 rounded-4">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-user-circle fa-3x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1"><?php echo e($mensajeBienvenida); ?></h2>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <?php echo e(now()->format('l, d \d\e F \d\e Y')); ?>

                            </p>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-light text-dark p-3">
                                <i class="fas fa-user me-1"></i> <?php echo e(ucfirst($usuario->rol)); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-success border-2 rounded-4 stat-card">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-warning bg-opacity-10 mx-auto mb-3">
                        <i class="fas fa-star fa-2x text-warning"></i>
                    </div>
                    <h3 class="card-title mb-3">Puntos Bienestar</h3>
                    <p class="display-3 text-success fw-bold mb-2"><?php echo e(number_format($puntosTotales)); ?></p>
                    <p class="text-muted mb-0">puntos acumulados</p>
                    <?php if($puntosTotales >= 500): ?>
                        <span class="badge bg-warning text-dark mt-3">
                            <i class="fas fa-crown"></i> ¡Puedes canjear!
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 stat-card">
                <div class="card-body p-4">
                    <h4 class="card-title mb-3">
                        <i class="fas fa-graduation-cap text-success me-2"></i> 
                        Información Académica
                    </h4>
                    <hr class="my-3">
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-book me-2"></i>Carrera:</span>
                        <p class="fw-semibold mb-0"><?php echo e($usuario->carrera ?? 'No especificada'); ?></p>
                    </div>
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-layer-group me-2"></i>Semestre:</span>
                        <p class="fw-semibold mb-0"><?php echo e($usuario->semestre ?? 'No especificado'); ?></p>
                    </div>
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-clock me-2"></i>Jornada:</span>
                        <p class="fw-semibold mb-0"><?php echo e(ucfirst($usuario->jornada ?? 'No especificada')); ?></p>
                    </div>
                    <div class="info-item">
                        <span class="text-muted"><i class="fas fa-phone me-2"></i>Teléfono:</span>
                        <p class="fw-semibold mb-0"><?php echo e($usuario->telefono ?? 'No especificado'); ?></p>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3">
                    <a href="<?php echo e(route('perfil.edit')); ?>" class="btn btn-outline-success btn-sm w-100">
                        <i class="fas fa-edit me-1"></i> Editar Perfil
                    </a>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 stat-card">
                <div class="card-body p-4">
                    <h4 class="card-title mb-3">
                        <i class="fas fa-chart-bar text-success me-2"></i> 
                        Tus Estadísticas
                    </h4>
                    <hr class="my-3">
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-recycle text-success me-2"></i>Total Reciclajes:</span>
                        <span class="badge bg-success fs-6"><?php echo e($totalReciclajes); ?></span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-layer-group text-info me-2"></i>Depósitos:</span>
                        <span class="badge bg-info fs-6"><?php echo e($totalReciclajes); ?></span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-calendar-check text-primary me-2"></i>Miembro desde:</span>
                        <span class="fw-semibold"><?php echo e($usuario->fecha_registro->format('d/m/Y')); ?></span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-sign-in-alt text-secondary me-2"></i>Último acceso:</span>
                        <span class="fw-semibold">
                            <?php echo e($usuario->ultimo_login ? $usuario->ultimo_login->diffForHumans() : 'Primera vez'); ?>

                        </span>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3">
                    <div class="progress" style="height: 8px;">
                        <?php
                            $meta = 1000;
                            $porcentaje = min(100, ($puntosTotales / $meta) * 100);
                        ?>
                        <div class="progress-bar bg-success" style="width: <?php echo e($porcentaje); ?>%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block text-center">
                        <?php echo e($puntosTotales); ?>/<?php echo e($meta); ?> puntos para siguiente nivel
                    </small>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="mb-3">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Acciones Rápidas
                    </h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-success">
                            <i class="fas fa-camera me-1"></i> Clasificar Residuo
                        </a>
                        <a href="<?php echo e(route('clasificacion.historial')); ?>" class="btn btn-outline-success">
                            <i class="fas fa-list me-1"></i> Ver Historial
                        </a>
                        <a href="<?php echo e(route('clasificacion.estadisticas')); ?>" class="btn btn-outline-info">
                            <i class="fas fa-chart-pie me-1"></i> Estadísticas
                        </a>
                        <a href="<?php echo e(route('perfil.index')); ?>" class="btn btn-outline-primary">
                            <i class="fas fa-user me-1"></i> Mi Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-history text-success me-2"></i> 
                            Últimos Reciclajes
                        </h4>
                        <?php if($ultimosReciclajes->count() > 0): ?>
                            <a href="<?php echo e(route('clasificacion.historial')); ?>" class="btn btn-sm btn-outline-success">
                                Ver todos <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if($ultimosReciclajes->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4"><i class="fas fa-calendar me-1"></i> Fecha</th>
                                        <th><i class="fas fa-tag me-1"></i> Tipo de Residuo</th>
                                        <th><i class="fas fa-trash-can me-1"></i> Contenedor</th>
                                        <th><i class="fas fa-weight-scale me-1"></i> Peso</th>
                                        <th><i class="fas fa-star me-1"></i> Puntos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $ultimosReciclajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reciclaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-semibold"><?php echo e($reciclaje->fecha->format('d/m/Y')); ?></span>
                                            <br>
                                            <small class="text-muted"><?php echo e($reciclaje->fecha->format('H:i')); ?></small>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">
                                                <?php echo e($reciclaje->tipoResiduo->nombre ?? 'N/A'); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <?php if($reciclaje->contenedor): ?>
                                                <span class="badge" 
                                                      style="background-color: <?php echo e($reciclaje->contenedor->color_hex ?? '#ccc'); ?>; 
                                                             color: <?php echo e($reciclaje->contenedor->color == 'blanco' ? '#000' : '#fff'); ?>">
                                                    <i class="fas <?php echo e($reciclaje->contenedor->icono ?? 'fa-trash-can'); ?> me-1"></i>
                                                    <?php echo e(ucfirst($reciclaje->contenedor->color ?? 'N/A')); ?>

                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                <i class="fas fa-plus-circle me-1"></i>
                                                <?php echo e($reciclaje->puntos_obtenidos); ?>

                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-recycle fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Aún no has realizado reciclajes</h5>
                            <p class="text-muted mb-4">¡Comienza a reciclar y gana puntos!</p>
                            <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-success btn-lg">
                                <i class="fas fa-camera me-1"></i> Clasificar Residuo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .info-item p {
        margin-left: 1.8rem;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .progress {
        border-radius: 10px;
    }
    
    .progress-bar {
        border-radius: 10px;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/dashboard/user.blade.php ENDPATH**/ ?>