<?php

namespace Azuriom\Plugin\AuthFix\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\Permission;
use Azuriom\Plugin\AuthFix\Games\FixedMinecraftOfflineGame;
use Azuriom\Plugin\AuthFix\Support\FeatureSettings;
use Azuriom\Plugin\AuthFix\Support\PasswordPolicy;
use Illuminate\Validation\Rules\Password;

class AuthFixServiceProvider extends BasePluginServiceProvider
{
    /**
     * Register any plugin services.
     */
    public function register(): void
    {
        /*
         * Replace core classes through the container without editing core files.
         * Routes resolve controllers and form requests through the container.
         */
        $this->app->bind(
            \Azuriom\Http\Controllers\Auth\RegisterController::class,
            \Azuriom\Plugin\AuthFix\Http\Controllers\Auth\RegisterController::class
        );

        $this->app->bind(
            \Azuriom\Http\Requests\UserRequest::class,
            \Azuriom\Plugin\AuthFix\Http\Requests\UserRequest::class
        );

        $this->app->bind(
            \Azuriom\Http\Controllers\ProfileController::class,
            \Azuriom\Plugin\AuthFix\Http\Controllers\ProfileController::class
        );
    }

    /**
     * Bootstrap any plugin services.
     */
    public function boot(): void
    {
        $this->loadViews();

        $this->loadTranslations();

        $this->loadMigrations();

        $this->registerAdminNavigation();

        $this->registerPermissions();

        /*
         * Run after every service provider booted (AppServiceProvider sets the
         * core password policy and GameServiceProvider binds "game" during boot).
         */
        $this->app->booted(function (): void {
            if (! is_installed()) {
                return;
            }

            $minLength = PasswordPolicy::minLength();
            Password::defaults(static fn () => Password::min($minLength));

            if (config('azuriom.game') === 'mc-offline' && FeatureSettings::dashedOfflineUuidEnabled()) {
                $this->app->singleton('game', FixedMinecraftOfflineGame::class);
            }
        });
    }

    protected function registerPermissions(): void
    {
        Permission::registerPermissions([
            'authfix.admin' => 'authfix::admin.permission',
        ]);
    }

    /**
     * Admin dashboard navigation.
     */
    protected function adminNavigation(): array
    {
        return [
            'authfix' => [
                'name' => trans('authfix::admin.nav.title'),
                'type' => 'dropdown',
                'icon' => 'bi bi-shield-lock',
                'route' => 'authfix.admin.*',
                'permission' => 'authfix.admin',
                'items' => [
                    'authfix.admin.settings' => trans('authfix::admin.nav.settings'),
                ],
            ],
        ];
    }
}
