<nav class="admin-topbar">
    <div>
        <h5 class="mb-0 fw-bold"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h5>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3">
            <?php if(Auth::user()->isRoot()): ?>
                <span class="badge bg-danger">Root</span>
            <?php else: ?>
                <span class="badge bg-info">Auxiliar</span>
            <?php endif; ?>
        </span>
        <span class="me-3">
            <i class="fas fa-user-circle"></i> <?php echo e(Auth::user()->nombre); ?>

        </span>
        <span class="text-muted small">
            <i class="fas fa-calendar"></i> <?php echo e(now()->format('d/m/Y')); ?>

        </span>
    </div>
</nav>
<?php /**PATH D:\proyectos\recigestor-laravel\resources\views/admin/layouts/partials/navbar.blade.php ENDPATH**/ ?>