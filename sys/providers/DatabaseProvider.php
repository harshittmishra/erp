<?php

namespace Sys\providers;

use Arbor\config\Config;
use Arbor\container\ServiceProvider;
use Arbor\database\connection\ConnectionPool;
use Arbor\database\DBFactory;
use Arbor\database\orm\Model;
use Arbor\container\Container;

/**
 * Class DatabaseProvider
 *
 * This service provider is responsible for defining aliases for commonly used
 * services within the application. These aliases provide convenient shortcuts
 * to access core services from the dependency injection container.
 *
 * Unlike other providers, this provider doesn't register any new services;
 * it only creates aliases for services registered by other providers.
 *
 * @package Arbor\providers
 * 
 */
class DatabaseProvider extends ServiceProvider
{
    protected bool $deferred = false;

    /**
     * Register method implementation (required by ServiceProvider contract).
     *
     * This provider doesn't register any services, so this method is empty.
     * All functionality is handled through the aliases() method instead.
     *
     *
     * @return void
     */
    public function register(): void
    {
        Container::singleton(ConnectionPool::class, static function () {
            return new ConnectionPool(
                Config::get('database.connections'),
                Config::get('database.maxRetries'),
                Config::get('database.retryDelay')
            );
        });

        Container::singleton(DBFactory::class, static function () {
            return new DBFactory(
                Container::get(ConnectionPool::class),
                Config::get('database.default', 'main'),
                Config::get('database.schema_alter_grouping', true)
            );
        });
    }


    // boot services registered in this provider.
    public function boot(): void
    {
        $DBFactory = Container::resolve(DBFactory::class);
        Model::setResolver($DBFactory);
    }


    /**
     * Services provided.
     *
     * @return string[]
     */
    public function provides(): array
    {
        return [
            ConnectionPool::class,
            DBFactory::class,
        ];
    }

    /**
     * Define aliases for known core services.
     *
     * This method creates shorthand aliases that can be used to resolve
     * commonly used services from the container without using their
     * fully qualified class names.
     *
     * @return array<string, string> An associative array mapping alias names
     *                              to their corresponding service class names.
     */
    public function aliases(): array
    {
        return [
            'dbPool' => ConnectionPool::class,
            'DBFactory' => DBFactory::class,
        ];
    }
}
