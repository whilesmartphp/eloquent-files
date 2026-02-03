<?php

namespace Whilesmart\Files;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class FilesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/files.php', 'files');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/files.php' => config_path('files.php'),
        ], 'files-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'files-migrations');

        if (config('files.register_routes', true)) {
            $this->registerRoutes();
        }
    }

    protected function registerRoutes(): void
    {
        $middleware = config('files.route_middleware', ['api', 'auth:sanctum']);

        if (! in_array(\Illuminate\Routing\Middleware\SubstituteBindings::class, $middleware)
            && ! in_array('bindings', $middleware)
            && ! in_array('api', $middleware)) {
            $middleware[] = \Illuminate\Routing\Middleware\SubstituteBindings::class;
        }

        Route::group([
            'prefix' => config('files.route_prefix', 'api'),
            'middleware' => $middleware,
        ], function () {
            $this->loadRoutesFrom(__DIR__.'/../routes/files.php');
        });
    }
}
