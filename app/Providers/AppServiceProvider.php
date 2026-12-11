<?php

namespace App\Providers;

use App\Database\LegacyFloatPostgresConnection;
use App\Database\LegacyPostgresConnector;
use Illuminate\Database\Connection;
use Illuminate\Pagination\Paginator;
use Opcodes\LogViewer\Facades\LogViewer;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

/**
 * Class AppServiceProvider.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // PHP 8.4+ returns PostgreSQL double precision columns as floats; keep the
        // PHP 7.4 string values the application was written for (see the class).
        $this->app->bind('db.connector.pgsql', LegacyPostgresConnector::class);

        Connection::resolverFor('pgsql', function ($connection, $database, $prefix, $config) {
            return new LegacyFloatPostgresConnection($connection, $database, $prefix, $config);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
        View::addNamespace('errors', resource_path('views/errors'));

        // Log viewer (opcodesio/log-viewer): the routes already require the
        // 'admin' + 'is_super_admin' middleware (config/log-viewer.php).
        LogViewer::auth(fn ($request) => (bool) $request->user()?->hasAllAccess());
    }
}
