<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Autoload
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'Eat26Skin\\';
            if (strpos($class, $prefix) !== 0) {
                return;
            }

            $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
            $file = dirname(__DIR__) . '/includes/' . $relative . '.php';
            if (is_file($file)) {
                require $file;
            }
        });
    }
}
