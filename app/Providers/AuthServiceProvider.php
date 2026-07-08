<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Usuario;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        Gate::before(function (Usuario $user) {
            if ($user->rol === 'root') {
                return true;
            }
        });

        Gate::define('edit-user', function (Usuario $user, Usuario $targetUser) {
            if ($user->rol === 'root') return true;
            if ($user->rol === 'auxiliar' && in_array($targetUser->rol, ['user', 'docente'])) {
                return true;
            }
            return false;
        });

        Gate::define('delete-user', function (Usuario $user, Usuario $targetUser) {
            return $user->rol === 'root' && $user->id !== $targetUser->id;
        });

        Gate::define('toggle-user', function (Usuario $user, Usuario $targetUser) {
            if ($user->rol === 'root') return true;
            if ($user->rol === 'auxiliar' && in_array($targetUser->rol, ['user', 'docente'])) {
                return true;
            }
            return false;
        });

        Gate::define('assign-role', function (Usuario $user) {
            return $user->rol === 'root';
        });

        Gate::define('edit-points', function (Usuario $user) {
            return in_array($user->rol, ['root', 'auxiliar']);
        });

        Gate::define('edit-settings', function (Usuario $user) {
            return $user->rol === 'root';
        });

        Gate::define('view-audit-logs', function (Usuario $user) {
            return $user->rol === 'root';
        });

        Gate::define('manage-catalogs', function (Usuario $user) {
            return $user->rol === 'root' || $user->rol === 'auxiliar';
        });

        Gate::define('export-history', function (Usuario $user) {
            return in_array($user->rol, ['root', 'auxiliar']);
        });
    }
}