<?php

namespace Sys\providers;

use Arbor\container\Container;
use Arbor\router\Route;
use Arbor\container\ServiceProvider;
use Arbor\migration\Console as MigrationConsole;
use Arbor\migration\Migrator;

class MigrationProvider extends ServiceProvider
{
    public function register(): void
    {
        Container::singleton(
            Migrator::class,
            static function (): Migrator {
                return new Migrator();
            }
        );
    }

    public function boot(): void
    {
        // register migration console routes.
        Route::command('migrate:run', [MigrationConsole::class, 'run']);
        Route::command('migrate:rollback', [MigrationConsole::class, 'rollback']);
        Route::command('migrate:make', [MigrationConsole::class, 'make']);
    }
}
