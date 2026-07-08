{{-- resources/views/perfil/editar.blade.php --}}
@extends('layouts.app')

@section('title', 'Editar Perfil - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('perfil.index') }}">Mi Perfil</a></li>
    <li class="breadcrumb-item active">Editar Perfil</li>
@endsection

@section('content')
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
                    {{-- Mostrar errores --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('perfil.update') }}" id="profileForm">
                        @csrf
                        @method('PUT')
                        
                        {{-- Información básica --}}
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-user me-2"></i>
                            Información Personal
                        </h5>
                        
                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold">
                                <i class="fas fa-user text-success me-1"></i> Nombre Completo *
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('nombre') is-invalid @enderror" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre', $usuario->nombre) }}" 
                                   required
                                   placeholder="Ej: Juan Pérez">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Correo (solo lectura) --}}
                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">
                                <i class="fas fa-envelope text-success me-1"></i> Correo Electrónico
                            </label>
                            <input type="email" 
                                   class="form-control form-control-lg bg-light" 
                                   id="correo" 
                                   value="{{ $usuario->correo }}" 
                                   readonly
                                   disabled>
                            <small class="text-muted">El correo electrónico no se puede modificar.</small>
                        </div>

                        {{-- Teléfono --}}
                        <div class="mb-4">
                            <label for="telefono" class="form-label fw-semibold">
                                <i class="fas fa-phone text-success me-1"></i> Teléfono *
                            </label>
                            <input type="tel" 
                                   class="form-control form-control-lg @error('telefono') is-invalid @enderror" 
                                   id="telefono" 
                                   name="telefono" 
                                   value="{{ old('telefono', $usuario->telefono) }}" 
                                   required
                                   placeholder="3001234567"
                                   maxlength="10">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">10 dígitos, sin espacios ni guiones.</small>
                        </div>

                        {{-- Información académica --}}
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-graduation-cap me-2"></i>
                            Información Académica
                        </h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="carrera" class="form-label fw-semibold">
                                    <i class="fas fa-book text-success me-1"></i> Carrera *
                                </label>
                                <select class="form-select form-select-lg @error('carrera') is-invalid @enderror" 
                                        id="carrera" 
                                        name="carrera" 
                                        required>
                                    <option value="">Seleccionar carrera</option>
                                    @foreach(App\Models\Usuario::CARRERAS as $carrera)
                                        <option value="{{ $carrera }}" 
                                            {{ old('carrera', $usuario->carrera) == $carrera ? 'selected' : '' }}>
                                            {{ $carrera }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('carrera')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="semestre" class="form-label fw-semibold">
                                    <i class="fas fa-layer-group text-success me-1"></i> Semestre *
                                </label>
                                <select class="form-select form-select-lg @error('semestre') is-invalid @enderror" 
                                        id="semestre" 
                                        name="semestre" 
                                        required>
                                    <option value="">Seleccionar semestre</option>
                                    @foreach(App\Models\Usuario::SEMESTRES as $semestre)
                                        <option value="{{ $semestre }}" 
                                            {{ old('semestre', $usuario->semestre) == $semestre ? 'selected' : '' }}>
                                            Semestre {{ $semestre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('semestre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jornada" class="form-label fw-semibold">
                                <i class="fas fa-clock text-success me-1"></i> Jornada *
                            </label>
                                <select class="form-select form-select-lg @error('jornada') is-invalid @enderror" 
                                        id="jornada" 
                                        name="jornada" 
                                        required>
                                    <option value="">Seleccionar jornada</option>
                                    @foreach(App\Models\Usuario::JORNADA_MAP as $value => $label)
                                        <option value="{{ $value }}" 
                                            {{ old('jornada', $usuario->jornada) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            @error('jornada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Cambiar contraseña (opcional) --}}
                        <h5 class="mb-4 text-success">
                            <i class="fas fa-lock me-2"></i>
                            Cambiar Contraseña
                            <small class="text-muted fs-6 fw-normal">(opcional)</small>
                        </h5>

                        <div class="alert alert-info bg-light border-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Solo completa esta sección si deseas cambiar tu contraseña.
                        </div>

                        {{-- Contraseña actual --}}
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">
                                <i class="fas fa-key text-success me-1"></i> Contraseña Actual
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control form-control-lg @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password"
                                       placeholder="••••••••">
                                <span class="input-group-text" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye" id="toggleCurrentIcon"></i>
                                </span>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nueva contraseña --}}
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-semibold">
                                <i class="fas fa-lock text-success me-1"></i> Nueva Contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control form-control-lg @error('new_password') is-invalid @enderror" 
                                       id="new_password" 
                                       name="new_password"
                                       placeholder="••••••••">
                                <span class="input-group-text" onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye" id="toggleNewIcon"></i>
                                </span>
                            </div>
                            
                            {{-- Medidor de fortaleza --}}
                            <div id="passwordStrength" class="password-strength mt-2"></div>
                            
                            {{-- Requisitos --}}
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
                            
                            @error('new_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Confirmar contraseña --}}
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

                        {{-- Botones --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-lg px-4" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Guardar Cambios
                            </button>
                            <a href="{{ route('perfil.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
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
@endpush

@push('scripts')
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
@endpush