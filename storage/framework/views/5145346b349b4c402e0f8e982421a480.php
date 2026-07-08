<?php $__env->startSection('title', 'Clasificar Residuo - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item active">Clasificar</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-camera text-success me-2"></i>
                Clasificar Residuo
            </h2>
            <p class="text-muted">Usa la cámara para identificar el tipo de residuo y depositarlo en la caneca correcta.</p>
        </div>
    </div>

    
    <div id="loading-overlay" class="text-center py-5" style="display:none;">
        <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem;">
            <span class="visually-hidden">Clasificando...</span>
        </div>
        <h4 class="mt-3 text-muted">Analizando residuo...</h4>
    </div>

    
    <div id="camera-section" class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-video me-2"></i>Paso 1: Enfoca el residuo</h5>
        </div>
        <div class="card-body text-center">
            <div id="camera-error" class="alert alert-danger d-none"></div>
            <div id="camera-placeholder" class="py-5 text-muted">
                <i class="fas fa-camera fa-4x mb-3 d-block"></i>
                <p>Presiona "Iniciar cámara" para comenzar</p>
                <button id="btn-start-camera" class="btn btn-success btn-lg">
                    <i class="fas fa-play me-2"></i>Iniciar cámara
                </button>
            </div>
            <div id="camera-container" style="display:none;">
                <div class="position-relative d-inline-block">
                    <video id="video" autoplay playsinline
                           class="img-fluid rounded border"
                           style="max-height: 480px; min-width: 320px; background: #000;"></video>
                    <div id="scan-overlay" class="position-absolute top-0 start-0 w-100 h-100"
                         style="border: 3px solid rgba(40,167,69,0.5); border-radius: 4px; pointer-events: none; display:none;">
                        <div class="position-absolute top-50 start-50 translate-middle text-white fw-bold"
                             style="text-shadow: 0 0 10px rgba(0,0,0,0.8);">
                            <i class="fas fa-camera fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <button id="btn-capture" class="btn btn-success btn-lg">
                        <i class="fas fa-camera me-2"></i>Capturar
                    </button>
                    <button id="btn-stop-camera" class="btn btn-outline-danger btn-lg">
                        <i class="fas fa-stop me-2"></i>Detener
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div id="result-section" class="card shadow-sm mb-4" style="display:none;">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-search me-2"></i>Paso 2: Resultado de clasificación</h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-5 text-center">
                    <img id="preview" class="img-fluid rounded border" style="max-height: 300px;">
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <span class="badge bg-secondary fs-6 mb-2">Residuo detectado</span>
                        <h3 id="residuo-nombre" class="fw-bold">-</h3>
                    </div>
                    <div class="mb-3">
                        <span class="badge bg-info fs-6 mb-2">Confianza</span>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 me-3" style="height: 12px;">
                                <div id="confianza-bar" class="progress-bar bg-success" role="progressbar"
                                     style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <strong><span id="confianza-text">0</span>%</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <span class="badge bg-warning text-dark fs-6 mb-2">Caneca correspondiente</span>
                        <div id="caneca-display" class="d-flex align-items-center p-3 rounded border">
                            <div id="caneca-color-circle" class="me-3"
                                 style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #dee2e6;"></div>
                            <div>
                                <h4 id="caneca-nombre" class="mb-0 fw-bold">-</h4>
                                <small id="caneca-descripcion" class="text-muted">-</small>
                            </div>
                        </div>
                    </div>
                    <div id="clasificacion-feedback" class="alert d-none mb-0"></div>
                    <div id="clasificacion-sugerencia-box" class="alert alert-warning d-none mt-3 mb-0">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <span id="clasificacion-sugerencia-text"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div id="confirm-section" class="card shadow-sm mb-4" style="display:none;">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Paso 3: Confirmar reciclaje</h5>
        </div>
        <div class="card-body">
            <form id="form-registro">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="tipo_residuo" id="input-residuo">
                <input type="hidden" name="contenedor_id" id="input-contenedor">
                <input type="hidden" name="imagen" id="input-imagen">

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="observaciones" class="form-label fw-semibold">
                            <i class="fas fa-comment me-1"></i>Observaciones
                        </label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="2"
                                  placeholder="Opcional: alguna nota sobre el residuo"></textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" id="btn-submit" class="btn btn-success btn-lg flex-fill">
                        <i class="fas fa-check me-2"></i>Registrar reciclaje
                    </button>
                    <button type="button" id="btn-retry" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-redo me-2"></i>Nuevo
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-trash-alt me-2"></i>Guía rápida de canecas</h5>
        </div>
        <div class="card-body">
            <div class="row text-center g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded border" style="background: #f8f9fa;">
                        <div style="width: 40px; height: 80px; background: #fff; border: 3px solid #333; border-radius: 5px 5px 0 0; margin: 0 auto 8px;"></div>
                        <h6 class="fw-bold mb-1">BLANCA</h6>
                        <small class="text-muted">Papel, cartón, plástico, vidrio, metales</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded border" style="background: #f8f9fa;">
                        <div style="width: 40px; height: 80px; background: #28a745; border: 3px solid #1e7e34; border-radius: 5px 5px 0 0; margin: 0 auto 8px;"></div>
                        <h6 class="fw-bold mb-1">VERDE</h6>
                        <small class="text-muted">Restos de comida, orgánicos, hojas, césped</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded border" style="background: #f8f9fa;">
                        <div style="width: 40px; height: 80px; background: #343a40; border: 3px solid #23272b; border-radius: 5px 5px 0 0; margin: 0 auto 8px;"></div>
                        <h6 class="fw-bold mb-1">NEGRA</h6>
                        <small class="text-muted">No aprovechables, papel higiénico, empaques</small>
                    </div>
                </div>
            </div>
            <div class="mt-3 text-center">
                <small class="text-muted">
                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                    <strong>Peligrosos y electrónicos</strong> se entregan en puntos de recolección autorizados (no van en canecas comunes).
                </small>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/clasificacion.js'); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/clasificacion/index.blade.php ENDPATH**/ ?>