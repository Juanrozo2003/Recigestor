<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Registro - Recigestor</title>
    
    <!-- Estilos -->
    <link rel="stylesheet" href="<?php echo e(asset('css/Styles.css')); ?>">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .register-container {
            max-width: 600px;
            margin: 50px auto;
        }
        
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header i {
            font-size: 50px;
            color: #4CAF50;
        }
        
        .form-control {
            border-radius: 25px;
            border: 2px solid #e0e0e0;
            padding: 12px 20px;
        }
        
        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
            color: white;
        }
        
        .password-strength {
            margin-top: 5px;
            font-size: 0.9em;
        }
        
        .strength-weak { color: #f44336; }
        .strength-medium { color: #ff9800; }
        .strength-strong { color: #4CAF50; }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e0e0e0;
            border-left: none;
            cursor: pointer;
        }

        /* Estilos para el select */
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%234CAF50' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 12px;
            padding-right: 40px;
            font-size: 16px;
            line-height: 1.5;
            height: auto;
            min-height: 48px;
            color: #333;
        }

        select.form-control option[value=""] {
            color: #6c757d;
        }

        select.form-control option {
            padding: 12px;
            font-size: 16px;
            color: #333;
            background-color: white;
        }

        select.form-control:valid {
            color: #333;
        }

        select.form-control optgroup {
            font-weight: bold;
            color: #4CAF50;
            background-color: #f8f9fa;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Registro</h1>
        <a href="<?php echo e(url('/')); ?>" class="button">Volver a Inicio</a>
    </header>

    <div class="container register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h2>Crear Cuenta</h2>
                <p class="text-muted">Únete a Recigestor y comienza a ganar puntos</p>
            </div>

            <form method="POST" action="<?php echo e(route('register')); ?>" id="registerForm">
                <?php echo csrf_field(); ?>
                
                <div class="form-group">
                    <label for="nombre">
                        <i class="fas fa-user"></i> Nombre Completo:
                    </label>
                    <input type="text" 
                           id="nombre" 
                           name="nombre" 
                           class="form-control <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           value="<?php echo e(old('nombre')); ?>"
                           placeholder="Ej: Juan Pérez"
                           required>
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

                <div class="form-group">
                    <label for="correo">
                        <i class="fas fa-envelope"></i> Correo Electrónico:
                    </label>
                    <input type="email" 
                           id="correo" 
                           name="correo" 
                           class="form-control <?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           value="<?php echo e(old('correo')); ?>"
                           placeholder="usuario@gmail.com"
                           required>
                    <?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <small class="form-text text-muted">
                        Debe ser @gmail.com o @campusvirtual.aunarvillavicencio.edu.co
                    </small>
                </div>

                <div class="form-group">
                    <label for="telefono">
                        <i class="fas fa-phone"></i> Teléfono:
                    </label>
                    <input type="text" 
                           id="telefono" 
                           name="telefono" 
                           class="form-control <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           value="<?php echo e(old('telefono')); ?>"
                           placeholder="3001234567"
                           maxlength="10" 
                           pattern="\d{10}"
                           required>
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
                    <small class="form-text text-muted">Debe contener exactamente 10 dígitos</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="semestre">
                                <i class="fas fa-calendar-alt"></i> Semestre:
                            </label>
                            <select id="semestre" name="semestre" class="form-control" required>
                                <option value="">Selecciona tu semestre...</option>
                                <?php $__currentLoopData = App\Models\Usuario::SEMESTRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semestre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($semestre); ?>" <?php echo e(old('semestre') == $semestre ? 'selected' : ''); ?>>
                                        Semestre <?php echo e($semestre); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jornada">
                                <i class="fas fa-clock"></i> Jornada:
                            </label>
                            <select id="jornada" name="jornada" class="form-control" required>
                                <option value="">Selecciona...</option>
                                <?php $__currentLoopData = App\Models\Usuario::JORNADA_MAP; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>" <?php echo e(old('jornada') == $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="carrera">
                        <i class="fas fa-graduation-cap"></i> Carrera:
                    </label>
                    <select id="carrera" 
                            name="carrera" 
                            class="form-control <?php $__errorArgs = ['carrera'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">Selecciona tu carrera...</option>
                        <?php $__currentLoopData = App\Models\Usuario::CARRERAS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $carrera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($carrera); ?>" <?php echo e(old('carrera') == $carrera ? 'selected' : ''); ?>>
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

                <div class="form-group">
                    <label for="clave">
                        <i class="fas fa-lock"></i> Contraseña:
                    </label>
                    <div class="input-group">
                        <input type="password" 
                               id="clave" 
                               name="clave" 
                               class="form-control <?php $__errorArgs = ['clave'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               required>
                        <div class="input-group-append">
                            <span class="input-group-text" onclick="togglePassword('clave')">
                                <i class="fas fa-eye" id="toggleClave"></i>
                            </span>
                        </div>
                    </div>
                    <small class="form-text text-muted">
                        Mínimo 8 caracteres, 1 mayúscula, 1 minúscula, 1 número y 1 símbolo
                    </small>
                    <div id="passwordStrength" class="password-strength"></div>
                    <?php $__errorArgs = ['clave'];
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

                <div class="form-group">
                    <label for="clave_confirmation">
                        <i class="fas fa-lock"></i> Confirmar Contraseña:
                    </label>
                    <div class="input-group">
                        <input type="password" 
                               id="clave_confirmation" 
                               name="clave_confirmation" 
                               class="form-control" 
                               required>
                        <div class="input-group-append">
                            <span class="input-group-text" onclick="togglePassword('clave_confirmation')">
                                <i class="fas fa-eye" id="toggleConfirmacion"></i>
                            </span>
                        </div>
                    </div>
                    <div id="passwordMatch" class="password-strength"></div>
                </div>

                <button type="submit" class="btn btn-register btn-block">
                    <i class="fas fa-user-plus"></i> Registrarse
                </button>
                
                <div class="text-center mt-3">
                    <p>¿Ya tienes una cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión aquí</a></p>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <h3>Síguenos en redes sociales</h3>
        <div>
            <a href="#" class="social-button">FB</a>
            <a href="#" class="social-button">IG</a>
            <a href="#" class="social-button">TW</a>
        </div>
        <p>&copy; 2024 Recigestor. Todos los derechos reservados.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = fieldId === 'clave' ? 'toggleClave' : 'toggleConfirmacion';
            const toggleIcon = document.getElementById(icon);
            
            if (input.type === 'password') {
                input.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Validar fortaleza de contraseña en tiempo real
        document.getElementById('clave').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[\W_]+/)) strength++;
            
            const levels = ['Muy débil', 'Débil', 'Media', 'Fuerte', 'Muy fuerte'];
            const classes = ['strength-weak', 'strength-weak', 'strength-medium', 'strength-strong', 'strength-strong'];
            
            if (password.length > 0) {
                strengthDiv.textContent = 'Fortaleza: ' + (levels[strength - 1] || 'Muy débil');
                strengthDiv.className = 'password-strength ' + (classes[strength - 1] || 'strength-weak');
            } else {
                strengthDiv.textContent = '';
            }
        });

        // Validar coincidencia de contraseñas
        document.getElementById('clave_confirmation').addEventListener('input', function() {
            const password = document.getElementById('clave').value;
            const confirmation = this.value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmation.length > 0) {
                if (password === confirmation) {
                    matchDiv.textContent = '✓ Las contraseñas coinciden';
                    matchDiv.className = 'password-strength strength-strong';
                } else {
                    matchDiv.textContent = '✗ Las contraseñas no coinciden';
                    matchDiv.className = 'password-strength strength-weak';
                }
            } else {
                matchDiv.textContent = '';
            }
        });

        // Validar antes de enviar
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('clave').value;
            const confirmation = document.getElementById('clave_confirmation').value;
            const carrera = document.getElementById('carrera').value;
            const semestre = document.getElementById('semestre').value;
            const jornada = document.getElementById('jornada').value;
            
            if (password !== confirmation) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Validación',
                    text: 'Las contraseñas no coinciden.'
                });
                return false;
            }
            
            if (!carrera) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Validación',
                    text: 'Por favor selecciona tu carrera.'
                });
                return false;
            }
            
            if (!semestre) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Validación',
                    text: 'Por favor selecciona tu semestre.'
                });
                return false;
            }
            
            if (!jornada) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Validación',
                    text: 'Por favor selecciona tu jornada.'
                });
                return false;
            }
            
            // Validar teléfono
            const telefono = document.getElementById('telefono').value;
            if (!/^\d{10}$/.test(telefono)) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Validación',
                    text: 'El teléfono debe tener exactamente 10 dígitos numéricos.'
                });
                return false;
            }
            
            return true;
        });

        // Mostrar mensajes de SweetAlert
        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error de Validación',
                text: '<?php echo e(session('error')); ?>'
            });
        <?php endif; ?>

        // Función para refrescar el token CSRF
function refreshCSRFToken() {
    fetch('/csrf-token', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
        document.querySelector('input[name="_token"]').value = data.token;
    });
}

// Refrescar token después de cada error de validación
<?php if(session('error') || $errors->any()): ?>
    refreshCSRFToken();
<?php endif; ?>

        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Registro Exitoso',
                text: '<?php echo e(session('success')); ?>',
                confirmButtonText: 'Continuar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?php echo e(route("dashboard")); ?>';
                }
            });
        <?php endif; ?>

        // Mostrar errores de Laravel
        <?php if($errors->any()): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error de Validación',
                text: '<?php echo e($errors->first()); ?>'
            });
        <?php endif; ?>
    </script>
</body>
</html><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/auth/register.blade.php ENDPATH**/ ?>