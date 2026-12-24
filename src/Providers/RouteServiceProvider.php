<?php

namespace Azuriom\Plugin\AuthFix\Providers;

use Azuriom\Extensions\Plugin\BaseRouteServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends BaseRouteServiceProvider
{
    /**
     * Define the routes for the application.
     */
    public function loadRoutes(): void
    {
        Route::middleware('admin-access')
            ->prefix('admin/'.$this->plugin->id)
            ->name('authfix.admin.')
            ->group(plugin_path($this->plugin->id.'/routes/admin.php'));
    }
}
