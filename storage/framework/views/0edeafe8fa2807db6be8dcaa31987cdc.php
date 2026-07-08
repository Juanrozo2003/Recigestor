


<?php $__env->startSection('title', 'Mi Perfil - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">Mi Perfil</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <div class="avatar-circle bg-success text-white mx-auto">
                            <span class="avatar-text"><?php echo e(substr($usuario->nombre, 0, 1)); ?></span>
                        </div>
                    </div>
                    <h4 class="mb-1"><?php echo e($usuario->nombre); ?></h4>
                    <p class="text-muted mb-3"><?php echo e($usuario->correo); ?></p>
                    
                    <?php if($usuario->isAdmin()): ?>
                        <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                            <i class="fas fa-crown me-1"></i> Administrador
                        </span>
                    <?php else: ?>
                        <span class="badge bg-success mb-3 px-3 py-2">
                            <i class="fas fa-user me-1"></i> Usuario
                        </span>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="text-start">
                        <p class="mb-2">
                            <i class="fas fa-phone text-success me-2"></i>
                            <strong>Teléfono:</strong><br>
                            <span class="ms-4"><?php echo e($usuario->telefono ?? 'No especificado'); ?></span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-calendar text-success me-2"></i>
                            <strong>Miembro desde:</strong><br>
                            <span class="ms-4"><?php echo e($usuario->fecha_registro->format('d/m/Y')); ?></span>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-sign-in-alt text-success me-2"></i>
                            <strong>Último acceso:</strong><br>
                            <span class="ms-4"><?php echo e($usuario->ultimo_login ? $usuario->ultimo_login->diffForHumans() : 'Primera vez'); ?></span>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <a href="<?php echo e(route('perfil.edit')); ?>" class="btn btn-success w-100">
                        <i class="fas fa-edit me-1"></i> Editar Perfil
                    </a>
                </div>
            </div>
            
            
            <div class="card shadow-sm border-0 rounded-4 mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-simple text-success me-2"></i>
                        Mis Estadísticas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-recycle text-success me-2"></i>Total Reciclajes:</span>
                        <span class="badge bg-success"><?php echo e($totalReciclajes); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-star text-warning me-2"></i>Puntos Ganados:</span>
                        <span class="badge bg-warning text-dark"><?php echo e($totalPuntos); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-success text-white py-3 rounded-top-4">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Información Académica
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Carrera</label>
                                <p class="fs-5 fw-semibold mb-0"><?php echo e($usuario->carrera ?? 'No especificada'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Semestre</label>
                                <p class="fs-5 fw-semibold mb-0"><?php echo e($usuario->semestre ?? 'No especificado'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Jornada</label>
                                <p class="fs-5 fw-semibold mb-0"><?php echo e(ucfirst($usuario->jornada ?? 'No especificada')); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Puntos Bienestar</label>
                                <p class="fs-5 fw-semibold mb-0 text-success"><?php echo e(number_format($usuario->puntos_bienestar)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="<?php echo e(route('clasificacion.index')); ?>" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-camera fa-2x text-success mb-2"></i>
                                    <h6 class="mb-0">Clasificar Residuo</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?php echo e(route('clasificacion.historial')); ?>" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-history fa-2x text-info mb-2"></i>
                                    <h6 class="mb-0">Ver Historial</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?php echo e(route('dashboard')); ?>" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-tachometer-alt fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-0">Dashboard</h6>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .avatar-text {
        color: white;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .rounded-top-4 {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
    
    .info-box {
        transition: all 0.3s ease;
    }
    
    .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .action-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .action-card:hover {
        background-color: #f8f9fa;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #28a745 !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/perfil/index.blade.php ENDPATH**/ ?>