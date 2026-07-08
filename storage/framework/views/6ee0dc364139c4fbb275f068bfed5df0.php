


<?php $__env->startSection('title', 'Recigestor - Inicio'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-success mb-3">
                    <i class="fas fa-recycle me-2"></i>
                    Bienvenido a Recigestor
                </h1>
                <p class="lead fs-5 text-muted">
                    Reciclar es clave para cuidar el medio ambiente. ¡Únete a nosotros y aprende cómo!
                </p>
            </div>

            
            <div class="text-center mb-5">
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-success btn-lg me-3 px-4">
                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-success btn-lg px-4">
                        <i class="fas fa-user-plus"></i> Registrarse
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-success btn-lg me-3 px-4">
                        <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
                    </a>
                    <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-outline-success btn-lg px-4">
                        <i class="fas fa-camera"></i> Clasificar Residuos
                    </a>
                <?php endif; ?>
            </div>

            
            <div class="text-center mb-5">
                <img src="<?php echo e(asset('images/Designer.jpeg')); ?>" 
                     alt="Imagen de Reciclaje" 
                     class="img-fluid rounded-4 shadow-lg"
                     style="max-height: 400px; object-fit: cover;">
            </div>

            
            <?php if(auth()->guard()->check()): ?>
            <div class="card shadow-lg border-0 rounded-4 mb-5">
                <div class="card-header bg-success text-white text-center py-4 rounded-top-4">
                    <h2 class="mb-0">
                        <i class="fas fa-recycle me-2"></i>
                        Clasificación de Residuos
                    </h2>
                    <p class="mb-0 mt-2">Comienza a clasificar tus residuos y gana puntos de bienestar</p>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-success btn-lg">
                            <i class="fas fa-camera"></i> Ver Clasificación de Residuos
                        </a>
                    </div>

                    
                    <h4 class="mb-3">
                        <i class="fas fa-history text-success me-2"></i>
                        Tus últimos reciclajes
                    </h4>
                    
                    <?php
                        $ultimosReciclajes = App\Models\RegistroReciclaje::with(['tipoResiduo', 'contenedor'])
                            ->where('usuario_id', Auth::id())
                            ->orderBy('fecha', 'desc')
                            ->limit(5)
                            ->get();
                    ?>
                    
                    <?php if($ultimosReciclajes->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th><i class="fas fa-calendar me-1"></i> Fecha</th>
                                        <th><i class="fas fa-tag me-1"></i> Tipo</th>
                                        <th><i class="fas fa-trash-can me-1"></i> Contenedor</th>
                                        <th><i class="fas fa-star me-1"></i> Puntos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $ultimosReciclajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reciclaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($reciclaje->fecha->format('d/m/Y H:i')); ?></td>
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
                                                    <?php echo e(ucfirst($reciclaje->contenedor->color ?? 'N/A')); ?>

                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                +<?php echo e($reciclaje->puntos_obtenidos); ?>

                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="<?php echo e(route('clasificacion.historial')); ?>" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-list"></i> Ver historial completo
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 bg-light rounded-3">
                            <i class="fas fa-recycle fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-3">Aún no has realizado reciclajes. ¡Comienza ahora!</p>
                            <a href="<?php echo e(route('clasificacion.index')); ?>" class="btn btn-success">
                                <i class="fas fa-camera"></i> Clasificar Residuo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="card shadow-lg border-0 rounded-4 mb-4">
                <div class="card-header bg-gradient text-white text-center py-4 rounded-top-4" 
                     style="background: linear-gradient(135deg, #1a5e20 0%, #0d3b11 100%);">
                    <h2 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Impacto Ambiental
                    </h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    <?php echo e(App\Models\Usuario::where('rol', 'user')->where('activo', 1)->count()); ?>

                                </h3>
                                <p class="text-muted mb-0">Usuarios Activos</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-recycle fa-3x text-success mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    <?php echo e(App\Models\RegistroReciclaje::count()); ?>

                                </h3>
                                <p class="text-muted mb-0">Reciclajes Totales</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-layer-group fa-3x text-info mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    <?php echo e(App\Models\RegistroReciclaje::count()); ?>

                                </h3>
                                <p class="text-muted mb-0">Depósitos Totales</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    <?php echo e(App\Models\Usuario::sum('puntos_bienestar')); ?>

                                </h3>
                                <p class="text-muted mb-0">Puntos Totales</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            
            <div class="row g-4 mb-4">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light py-3">
                            <h4 class="mb-0">
                                <i class="fas fa-info-circle text-success me-2"></i>
                                Tipos de Contenedores
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php
                                    $contenedores = App\Models\Contenedor::all();
                                ?>
                                <?php $__currentLoopData = $contenedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contenedor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center p-3 border rounded-3">
                                        <div class="me-3">
                                            <span class="badge p-3" 
                                                  style="background-color: <?php echo e($contenedor->color_hex); ?>; 
                                                         color: <?php echo e($contenedor->color == 'blanco' ? '#000' : '#fff'); ?>">
                                                <i class="fas <?php echo e($contenedor->icono ?? 'fa-trash-can'); ?> fa-2x"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h6 class="mb-1"><?php echo e(ucfirst($contenedor->color)); ?></h6>
                                            <p class="mb-0 small text-muted"><?php echo e($contenedor->descripcion); ?></p>
                                            <span class="badge bg-success mt-2"><?php echo e($contenedor->puntos_base); ?> pts/kg</span>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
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
    .stat-card {
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .bg-gradient {
        background: linear-gradient(135deg, #1a5e20 0%, #0d3b11 100%);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(25, 135, 84, 0.05);
    }
    .rounded-4 {
        border-radius: 1rem !important;
    }
    .rounded-top-4 {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/home.blade.php ENDPATH**/ ?>