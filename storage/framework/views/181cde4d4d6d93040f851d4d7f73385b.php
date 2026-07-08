<?php $__env->startSection('title', 'Gestión de Usuarios'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>Gestión de Usuarios</h4>
    <a href="<?php echo e(route('admin.usuarios.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Crear Usuario
    </a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="buscar" placeholder="Buscar por nombre o correo..." value="<?php echo e(request('buscar')); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="rol">
                    <option value="">Todos los roles</option>
                    <option value="root" <?php echo e(request('rol') === 'root' ? 'selected' : ''); ?>>Root</option>
                    <option value="auxiliar" <?php echo e(request('rol') === 'auxiliar' ? 'selected' : ''); ?>>Auxiliar</option>
                    <option value="docente" <?php echo e(request('rol') === 'docente' ? 'selected' : ''); ?>>Docente</option>
                    <option value="user" <?php echo e(request('rol') === 'user' ? 'selected' : ''); ?>>Estudiante</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="activo">
                    <option value="">Todos los estados</option>
                    <option value="1" <?php echo e(request('activo') === '1' ? 'selected' : ''); ?>>Activos</option>
                    <option value="0" <?php echo e(request('activo') === '0' ? 'selected' : ''); ?>>Inactivos</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Puntos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="fw-semibold"><?php echo e($usuario->nombre); ?></td>
                            <td><?php echo e($usuario->correo); ?></td>
                            <td>
                                <?php switch($usuario->rol):
                                    case ('root'): ?>
                                        <span class="badge bg-danger">Root</span>
                                        <?php break; ?>
                                    <?php case ('auxiliar'): ?>
                                        <span class="badge bg-warning text-dark">Auxiliar</span>
                                        <?php break; ?>
                                    <?php case ('docente'): ?>
                                        <span class="badge bg-info text-dark">Docente</span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="badge bg-success">Estudiante</span>
                                <?php endswitch; ?>
                            </td>
                            <td>
                                <?php if($usuario->activo): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($usuario->puntos_bienestar ?? 0); ?></td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-user', $usuario)): ?>
                                    <a href="<?php echo e(route('admin.usuarios.edit', $usuario)); ?>" class="btn btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit-user', $usuario)): ?>
                                    <?php if(auth()->user()->isRoot() || !in_array($usuario->rol, ['root', 'auxiliar'])): ?>
                                    <form method="POST" action="<?php echo e(route('admin.usuarios.toggle', $usuario)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-outline-<?php echo e($usuario->activo ? 'warning' : 'success'); ?>" title="<?php echo e($usuario->activo ? 'Desactivar' : 'Activar'); ?>">
                                            <i class="bi bi-<?php echo e($usuario->activo ? 'pause-circle' : 'play-circle'); ?>"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete-user', $usuario)): ?>
                                    <form method="POST" action="<?php echo e(route('admin.usuarios.destroy', $usuario)); ?>" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este usuario permanentemente?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($usuarios->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($usuarios->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/admin/usuarios/index.blade.php ENDPATH**/ ?>