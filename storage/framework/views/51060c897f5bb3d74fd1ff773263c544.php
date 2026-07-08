


<?php $__env->startSection('title', 'Editar Perfil - Recigestor'); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('perfil.index')); ?>">Mi Perfil</a></li>
    <li class="breadcrumb-item active">Editar Perfil</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white py-4 rounded-top-4">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>
                        Editar Perfil
                    </h4>
                </div>
                
                <div class="card-body p-4 p-lg-5">
                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('perfil.update')); ?>" id="profileForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-user me-2"></i>
                            Información Personal
                        </h5>
                        
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold">
                                <i class="fas fa-user text-success me-1"></i> Nombre Completo *
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="<?php echo e(old('nombre', $usuario->nombre)); ?>" 
                                   required
                                   placeholder="Ej: Juan Pérez">
                            <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">
                                <i class="fas fa-envelope text-success me-1"></i> Correo Electrónico
                            </label>
                            <input type="email" 
                                   class="form-control form-control-lg bg-light" 
                                   id="correo" 
                                   value="<?php echo e($usuario->correo); ?>" 
                                   readonly
                                   disabled>
                            <small class="text-muted">El correo electrónico no se puede modificar.</small>
                        </div>

                        
                        <div class="mb-4">
                            <label for="telefono" class="form-label fw-semibold">
                                <i class="fas fa-phone text-success me-1"></i> Teléfono *
                            </label>
                            <input type="tel" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="telefono" 
                                   name="telefono" 
                                   value="<?php echo e(old('telefono', $usuario->telefono)); ?>" 
                                   required
                                   placeholder="3001234567"
                                   maxlength="10">
                            <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">10 dígitos, sin espacios ni guiones.</small>
                        </div>

                        
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-graduation-cap me-2"></i>
                            Información Académica
                        </h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="carrera" class="form-label fw-semibold">
                                    <i class="fas fa-book text-success me-1"></i> Carrera *
                                </label>
                                <select class="form-select form-select-lg <?php $__errorArgs = ['carrera'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="carrera" 
                                        name="carrera" 
                                        required>
                                    <option value="">Seleccionar carrera</option>
                                    <?php $__currentLoopData = App\Models\Usuario::CARRERAS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $carrera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($carrera); ?>" 
                                            <?php echo e(old('carrera', $usuario->carrera) == $carrera ? 'selected' : ''); ?>>
                                            <?php echo e($carrera); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['carrera'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="semestre" class="form-label fw-semibold">
                                    <i class="fas fa-layer-group text-success me-1"></i> Semestre *
                                </label>
                                <select class="form-select form-select-lg <?php $__errorArgs = ['semestre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="semestre" 
                                        name="semestre" 
                                        required>
                                    <option value="">Seleccionar semestre</option>
                                    <?php $__currentLoopData = App\Models\Usuario::SEMESTRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semestre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($semestre); ?>" 
                                            <?php echo e(old('semestre', $usuario->semestre) == $semestre ? 'selected' : ''); ?>>
                                            Semestre <?php echo e($semestre); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['semestre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jornada" class="form-label fw-semibold">
                                <i class="fas fa-clock text-success me-1"></i> Jornada *
                            </label>
                                <select class="form-select form-select-lg <?php $__errorArgs = ['jornada'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="jornada" 
                                        name="jornada" 
                                        required>
                                    <option value="">Seleccionar jornada</option>
                                    <?php $__currentLoopData = App\Models\Usuario::JORNADA_MAP; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>" 
                                            <?php echo e(old('jornada', $usuario->jornada) == $value ? 'selected' : ''); ?>>
                                            <?php echo e($label); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            <?php $__errorArgs = ['jornada'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-lock me-2"></i>
                            Cambiar Contraseña
                            <small class="text-muted fs-6 fw-normal">(opcional)</small>
                        </h5>

                        <div class="alert alert-info bg-light border-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Solo completa esta sección si deseas cambiar tu contraseña.
                        </div>

                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">
                                <i class="fas fa-key text-success me-1"></i> Contraseña Actual
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control form-control-lg <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="current_password" 
                                       name="current_password"
                                       placeholder="••••••••">
                                <span class="input-group-text" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye" id="toggleCurrentIcon"></i>
                                </span>
                            </div>
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-semibold">
                                <i class="fas fa-lock text-success me-1"></i> Nueva Contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control form-control-lg <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="new_password" 
                                       name="new_password"
                                       placeholder="••••••••">
                                <span class="input-group-text" onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye" id="toggleNewIcon"></i>
                                </span>
                            </div>
                            
                            
                            <div id="passwordStrength" class="password-strength mt-2"></div>
                            
                            
                            <div class="password-requirements mt-2">
                                <small class="text-muted">La contraseña debe contener:</small>
                                <ul class="list-unstyled mb-0 small">
                                    <li id="req-length"><i class="fas fa-times-circle text-danger"></i> Mínimo 8 caracteres</li>
                                    <li id="req-uppercase"><i class="fas fa-times-circle text-danger"></i> Una letra mayúscula</li>
                                    <li id="req-lowercase"><i class="fas fa-times-circle text-danger"></i> Una letra minúscula</li>
                                    <li id="req-number"><i class="fas fa-times-circle text-danger"></i> Un número</li>
                                    <li id="req-special"><i class="fas fa-times-circle text-danger"></i> Un carácter especial</li>
                                </ul>
                            </div>
                            
                            <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-4">
                            <label for="new_password_confirmation" class="form-label fw-semibold">
                                <i class="fas fa-check-circle text-success me-1"></i> Confirmar Nueva Contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control form-control-lg" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation"
                                       placeholder="Repite la contraseña">
                                <span class="input-group-text" onclick="togglePassword('new_password_confirmation')">
                                    <i class="fas fa-eye" id="toggleConfirmIcon"></i>
                                </span>
                            </div>
                            <div id="password-match-feedback" class="invalid-feedback d-none">
                                Las contraseñas no coinciden.
                            </div>
                        </div>

                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-lg px-4" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Guardar Cambios
                            </button>
                            <a href="<?php echo e(route('perfil.index')); ?>" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .password-strength {
        height: 5px;
        border-radius: 3px;
        transition: all 0.3s ease;
        background-color: #e9ecef;
    }
    
    .strength-weak { background-color: #dc3545; width: 25%; }
    .strength-fair { background-color: #ffc107; width: 50%; }
    .strength-good { background-color: #17a2b8; width: 75%; }
    .strength-strong { background-color: #28a745; width: 100%; }
    
    .input-group-text {
        cursor: pointer;
        background-color: white;
        border-left: none;
    }
    
    .input-group .form-control {
        border-right: none;
    }
    
    .input-group .form-control:focus + .input-group-text {
        border-color: #86b7fe;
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

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('new_password_confirmation');
    const strengthBar = document.getElementById('passwordStrength');
    const submitBtn = document.getElementById('submitBtn');
    
    // Validación de fortaleza de contraseña
    if (newPassword) {
        newPassword.addEventListener('input', function() {
            validatePassword(this.value);
            checkPasswordMatch();
        });
    }
    
    if (confirmPassword) {
        confirmPassword.addEventListener('input', checkPasswordMatch);
    }
    
    function validatePassword(value) {
        if (!value) {
            strengthBar.className = 'password-strength';
            resetRequirements();
            return;
        }
        
        const hasLength = value.length >= 8;
        const hasUpper = /[A-Z]/.test(value);
        const hasLower = /[a-z]/.test(value);
        const hasNumber = /[0-9]/.test(value);
        const hasSpecial = /[^a-zA-Z0-9]/.test(value);
        
        updateRequirement('length', hasLength);
        updateRequirement('uppercase', hasUpper);
        updateRequirement('lowercase', hasLower);
        updateRequirement('number', hasNumber);
        updateRequirement('special', hasSpecial);
        
        const strength = [hasLength, hasUpper, hasLower, hasNumber, hasSpecial]
            .filter(Boolean).length;
        
        updateStrengthBar(strength);
    }
    
    function updateRequirement(id, isValid) {
        const element = document.getElementById(`req-${id}`);
        if (!element) return;
        
        const icon = element.querySelector('i');
        if (isValid) {
            icon.className = 'fas fa-check-circle text-success';
        } else {
            icon.className = 'fas fa-times-circle text-danger';
        }
    }
    
    function resetRequirements() {
        ['length', 'uppercase', 'lowercase', 'number', 'special'].forEach(id => {
            const element = document.getElementById(`req-${id}`);
            if (element) {
                element.querySelector('i').className = 'fas fa-times-circle text-danger';
            }
        });
    }
    
    function updateStrengthBar(strength) {
        strengthBar.className = 'password-strength';
        
        if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
        } else if (strength === 3) {
            strengthBar.classList.add('strength-fair');
        } else if (strength === 4) {
            strengthBar.classList.add('strength-good');
        } else if (strength === 5) {
            strengthBar.classList.add('strength-strong');
        }
    }
    
    function checkPasswordMatch() {
        const feedback = document.getElementById('password-match-feedback');
        
        if (confirmPassword.value && newPassword.value !== confirmPassword.value) {
            confirmPassword.classList.add('is-invalid');
            if (feedback) feedback.classList.remove('d-none');
        } else if (confirmPassword.value) {
            confirmPassword.classList.remove('is-invalid');
            confirmPassword.classList.add('is-valid');
            if (feedback) feedback.classList.add('d-none');
        }
    }
    
    // Validación del formulario
    const form = document.getElementById('profileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const currentPwd = document.getElementById('current_password').value;
            const newPwd = document.getElementById('new_password').value;
            
            // Si se intenta cambiar contraseña, validar que todos los campos estén completos
            if (currentPwd || newPwd) {
                if (!currentPwd) {
                    e.preventDefault();
                    alert('Debes ingresar tu contraseña actual para cambiarla.');
                    return;
                }
                if (!newPwd) {
                    e.preventDefault();
                    alert('Debes ingresar la nueva contraseña.');
                    return;
                }
            }
            
            // Deshabilitar botón para prevenir doble envío
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';
        });
    }
});

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const iconId = inputId === 'current_password' ? 'toggleCurrentIcon' : 
                   (inputId === 'new_password' ? 'toggleNewIcon' : 'toggleConfirmIcon');
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/perfil/editar.blade.php ENDPATH**/ ?>