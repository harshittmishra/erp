<?php

namespace App\support;

use Arbor\view\View;
use Arbor\config\Config;
use Arbor\collections\Collect;
use Arbor\migration\Migrate;


class ModuleRegistrar
{
    public static function register(
        string $folder,
        string $path,
        array $dependencies = []
    ): void {

        $assets_url = Config::get('root.assets_url') . "/{$folder}/";

        Collect::add('import-map', [
            "{$folder}/" => $assets_url
        ]);

        View::registerScheme(
            $folder,
            $path,
            $assets_url
        );

        Migrate::registerModule(
            $folder,
            normalizeDirPath($path . '/database'),
            $dependencies
        );
    }
}
