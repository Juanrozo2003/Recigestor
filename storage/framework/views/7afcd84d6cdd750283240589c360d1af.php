
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="Recigestor - Sistema de gestión de reciclaje y puntos de bienestar universitario">
    <meta name="keywords" content="reciclaje, puntos, bienestar, universidad, sostenibilidad">
    <meta name="author" content="Recigestor">
    
    <title><?php echo $__env->yieldContent('title', 'Recigestor - Sistema de Reciclaje Universitario'); ?></title>
    
    
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1 0 auto;
        }
        
        /* Header Styles */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .navbar-brand i {
            animation: spin 3s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            25% { transform: rotate(15deg); }
            75% { transform: rotate(-15deg); }
            100% { transform: rotate(0deg); }
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        
        .dropdown-item {
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: #198754;
            color: white;
            padding-left: 2rem;
        }
        
        .dropdown-item.text-danger:hover {
            background-color: #dc3545;
            color: white !important;
        }
        
        /* Footer Styles */
        footer {
            background: linear-gradient(135deg, #1a5e20 0%, #0d3b11 100%);
            color: white;
            margin-top: auto;
            padding: 3rem 0 1rem 0;
        }
        
        .footer-title {
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #28a745;
            border-radius: 2px;
        }
        
        .footer-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 0.5rem;
        }
        
        .footer-link:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .footer-link i {
            margin-right: 8px;
            font-size: 0.9rem;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 1rem;
        }
        
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: #28a745;
            color: white;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 2rem;
            padding-top: 1.5rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        /* Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }
        
        /* Button Styles */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-outline-success:hover {
            transform: translateY(-2px);
        }
        
        /* Breadcrumb Styles */
        .breadcrumb {
            background-color: transparent;
            padding: 1rem 0;
        }
        
        .breadcrumb-item a {
            color: #198754;
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-item.active {
            color: #6c757d;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            footer {
                padding: 2rem 0 1rem 0;
            }
            
            .footer-title {
                margin-top: 1.5rem;
            }
        }
        
        /* Animaciones */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Badge personalizado */
        .badge-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Tabla personalizada */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead th {
            background-color: #198754;
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr:hover {
            background-color: rgba(25, 135, 84, 0.05);
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-success">
            <div class="container">
                
                <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                    <i class="fas fa-recycle me-2"></i> 
                    Recigestor
                </a>
                
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                
                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" 
                               href="<?php echo e(route('home')); ?>">
                                <i class="fas fa-home"></i> Inicio
                            </a>
                        </li>
                        
                        <?php if(auth()->guard()->check()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('dashboard')); ?>">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('clasificacion.*') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('clasificacion.index')); ?>">
                                    <i class="fas fa-camera"></i> Clasificar
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('clasificacion.historial') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('clasificacion.historial')); ?>">
                                    <i class="fas fa-history"></i> Historial
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('clasificacion.estadisticas') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('clasificacion.estadisticas')); ?>">
                                    <i class="fas fa-chart-bar"></i> Estadísticas
                                </a>
                            </li>
                        <?php endif; ?>
                        

                    </ul>
                    
                    
                    <ul class="navbar-nav ms-auto">
                        <?php if(auth()->guard()->guest()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('login')); ?>">
                                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('register')); ?>">
                                    <i class="fas fa-user-plus"></i> Registrarse
                                </a>
                            </li>
                        <?php else: ?>
                            
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" 
                                   role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i> 
                                    <?php echo e(Auth::user()->nombre); ?>

                                    <?php if(Auth::user()->isAdmin()): ?>
                                        <span class="badge bg-warning text-dark ms-1">Admin</span>
                                    <?php endif; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li class="dropdown-header">
                                        <strong><?php echo e(Auth::user()->nombre); ?></strong><br>
                                        <small class="text-muted"><?php echo e(Auth::user()->correo); ?></small>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard')); ?>">
                                            <i class="fas fa-tachometer-alt"></i> Dashboard
                                        </a>
                                    </li>
                                    
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('perfil.index')); ?>">
                                            <i class="fas fa-user"></i> Mi Perfil
                                        </a>
                                    </li>
                                    
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('perfil.edit')); ?>">
                                            <i class="fas fa-edit"></i> Editar Perfil
                                        </a>
                                    </li>
                                    
                                    <?php if(Auth::user()->isAdmin()): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li class="dropdown-header">Administración</li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fas fa-users"></i> Gestionar Usuarios
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fas fa-chart-bar"></i> Estadísticas
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fas fa-cog"></i> Configuración
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <li>
                                        <form method="POST" action="<?php echo e(route('logout')); ?>" id="logout-form">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        
        
        <?php if (! empty(trim($__env->yieldContent('breadcrumb')))): ?>
            <div class="bg-light border-bottom">
                <div class="container">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <?php echo $__env->yieldContent('breadcrumb'); ?>
                        </ol>
                    </nav>
                </div>
            </div>
        <?php endif; ?>
    </header>
    
    
    <main class="fade-in">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    
    <footer>
        <div class="container">
            <div class="row">
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="footer-title">
                        <i class="fas fa-recycle me-2"></i> Recigestor
                    </h5>
                    <p class="mb-3" style="color: rgba(255,255,255,0.8);">
                        Sistema de gestión de reciclaje y puntos de bienestar universitario. 
                        Contribuyendo a un futuro más sostenible.
                    </p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/aunarvillavo" class="social-icon" target="_blank" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://aunarvillavicencio.edu.co/" class="social-icon" target="_blank" title="Sitio web UNAR">
                            <i class="fas fa-globe"></i>
                        </a>
                        <a href="https://www.instagram.com/aunarvillavo" class="social-icon" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@aunarvillavo" class="social-icon" target="_blank" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('home')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Inicio</a></li>
                        <?php if(auth()->guard()->check()): ?>
                            <li><a href="<?php echo e(route('dashboard')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Dashboard</a></li>
                            <li><a href="<?php echo e(route('perfil.index')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Mi Perfil</a></li>
                            <li><a href="<?php echo e(route('clasificacion.index')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Clasificar</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo e(route('login')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Iniciar Sesión</a></li>
                            <li><a href="<?php echo e(route('register')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Registrarse</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Recursos</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://archivo.minambiente.gov.co/index.php/noticias-minambiente/4595-gobierno-unifica-el-codigo-de-colores-para-la-separacion-de-residuos-en-la-fuente-a-nivel-nacional" class="footer-link" target="_blank"><i class="fas fa-chevron-right"></i> Guía de Reciclaje</a></li>
                        <li><a href="https://historico.villavicencio.gov.co/NuestraAlcaldia/SalaDePrensa/Paginas/A-SEPARAR-LOS-RESIDUOS-S%C3%93LIDOS-COMO--DISPONE-EL-NUEVO-C%C3%93DIGO-DE-COLORES-.aspx" class="footer-link" target="_blank"><i class="fas fa-chevron-right"></i> Tipos de Residuos</a></li>
                        <li><a href="<?php echo e(route('terminos')); ?>" class="footer-link"><i class="fas fa-chevron-right"></i> Términos y Condiciones</a></li>
                    </ul>
                </div>
                
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Contacto</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3" style="color: rgba(255,255,255,0.8);">
                            <i class="fas fa-phone me-2 text-success"></i>
                            301 5406116
                        </li>
                        <li class="mb-3" style="color: rgba(255,255,255,0.8);">
                            <i class="fas fa-envelope me-2 text-success"></i>
                            inscripciones@aunarvillavicencio.edu.co
                        </li>
                        <li style="color: rgba(255,255,255,0.8);">
                            <i class="fas fa-clock me-2 text-success"></i>
                            <?php
                                $horarioStart = app(\App\Services\SettingsService::class)->get('operational_hours_start', '06:00');
                                $horarioEnd = app(\App\Services\SettingsService::class)->get('operational_hours_end', '18:00');
                            ?>
                            Lunes a Viernes: <?php echo e(\Carbon\Carbon::parse($horarioStart)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($horarioEnd)->format('g:i A')); ?>

                        </li>
                    </ul>
                </div>
            </div>
            
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-md-start text-center mb-2 mb-md-0">
                        &copy; <?php echo e(date('Y')); ?> Recigestor. Todos los derechos reservados.
                    </div>
                    <div class="col-md-6 text-md-end text-center">
                        <span class="me-3">
                            <i class="fas fa-leaf text-success"></i> 
                            Comprometidos con el medio ambiente
                        </span>
                        <span>
                            <i class="fas fa-code"></i> 
                            v1.0.0
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    
    <script>
        // Confirmación de logout
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de que deseas cerrar sesión?')) {
                        e.preventDefault();
                    }
                });
            }
            
            // Tooltips de Bootstrap
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Popovers de Bootstrap
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        
        // Función para mostrar mensajes toast (notificaciones)
        function showToast(message, type = 'success') {
            // Implementar según necesidad
            console.log(`[${type.toUpperCase()}] ${message}`);
        }
        
        // Auto-ocultar alertas después de 5 segundos
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-important)');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH D:\proyectos\recigestor-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>