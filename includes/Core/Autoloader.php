<?php
namespace ConventionTools\Core;

class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(
            function ($class) {

                if (! str_starts_with($class, 'ConventionTools\\')) {
                    return;
                }

                $class = str_replace(
                    'ConventionTools\\',
                    '',
                    $class
                );

                $class = str_replace(
                    '\\',
                    DIRECTORY_SEPARATOR,
                    $class
                );

                $file = CT_PLUGIN_PATH .
                    'includes/' .
                    $class .
                    '.php';

                if (is_file($file)) {
                    require $file;
                }

            }
        );
    }
}