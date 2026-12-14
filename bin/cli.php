<?php

/**
 * Front Controller - CLI entry point
 * 
 * @package Arbor
 * 
 */

use Arbor\bootstrap\App;
use Arbor\execution\ExecutionKernel;
use Sys\providers\ConfigProvider;
use Arbor\config\Config;

$root = dirname(__DIR__);

// Load Composer autoloader
require_once $root . '/vendor/autoload.php';

// Bootstrap and configure the application
$app = (new App())
    ->providers(ConfigProvider::class)
    ->providers(Config::get('sysProviders'))
    ->providers(Config::get('appProviders'))
    ->boot();


// handling Cli
$result = $app->get(ExecutionKernel::class)
    ->cli();

exit($result);
