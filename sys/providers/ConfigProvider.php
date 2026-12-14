<?php

namespace Sys\providers;

use Arbor\container\ServiceProvider;
use Arbor\config\Configurator;
use Arbor\container\Container;
use Arbor\jsonConfig\JsonConfigurator;

class ConfigProvider extends ServiceProvider
{
    public function register(): void
    {
        // environment variables.
        $jsonConfig = new JsonConfigurator(
            path: $GLOBALS['root'] . '/env/',
            shouldMerge: true,
            suffix: getenv('ARBOR_APP_ENV') ?: 'development',
        );

        Container::singleton(JsonConfigurator::class, static fn() => $jsonConfig);

        // application configuration.
        $config = new Configurator($GLOBALS['root'] . '/configs');
        $config->finalize();

        Container::singleton(Configurator::class, static fn() => $config);
    }
}
