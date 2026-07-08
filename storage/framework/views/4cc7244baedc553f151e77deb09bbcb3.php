<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin - Recigestor'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }

        .admin-sidebar {
            position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
            background: linear-gradient(180deg, #1a5e20 0%, #0d3b11 100%);
            color: white; z-index: 1000; overflow-y: auto;
            transition: width 0.3s ease;
        }
        .admin-sidebar .sidebar-brand {
            padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-sidebar .sidebar-brand h4 { font-weight: 700; margin: 0; }
        .admin-sidebar .sidebar-brand small { color: rgba(255,255,255,0.6); }

        .sidebar-menu { padding: 1rem 0; list-style: none; }
        .sidebar-menu .menu-header {
            padding: 0.5rem 1.5rem; font-size: 0.75rem; text-transform: uppercase;
            color: rgba(255,255,255,0.4); font-weight: 600; letter-spacing: 1px;
        }
        .sidebar-menu li a {
            display: flex; align-items: center; padding: 0.75rem 1.5rem;
            color: rgba(255,255,255,0.8); text-decoration: none;
            transition: all 0.3s ease; border-left: 3px solid transparent;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1); color: white;
            border-left-color: #28a745;
        }
        .sidebar-menu li a i { width: 24px; margin-right: 10px; text-align: center; }

        .admin-main { margin-left: 260px; min-height: 100vh; }

        .admin-topbar {
            background: white; padding: 0.75rem 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
        }
        .admin-content { padding: 2rem; }

        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #eee; font-weight: 600; }

        .table thead th { background: #198754; color: white; font-weight: 600; border: none; }
        .table tbody tr:hover { background: rgba(25,135,84,0.05); }

        .btn { border-radius: 8px; font-weight: 500; transition: all 0.3s ease; }
        .btn-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(40,167,69,0.3); }

        .badge { padding: 0.5rem 0.8rem; border-radius: 20px; font-weight: 500; }

        .alert { border-radius: 10px; border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }

        @media (max-width: 768px) {
            .admin-sidebar { width: 0; overflow: hidden; }
            .admin-main { margin-left: 0; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php echo $__env->make('admin.layouts.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="admin-main">
        <?php echo $__env->make('admin.layouts.partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="admin-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(el) { new bootstrap.Tooltip(el); });

            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert:not(.alert-important)');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\proyectos\recigestor-laravel\resources\views/admin/layouts/admin.blade.php ENDPATH**/ ?>