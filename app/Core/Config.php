<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

final class Config
{
    public static function load(string $configDir): array
    {
        $config = [];
        foreach (glob($configDir . '/*.php') as $file) {
            $name = basename($file, '.php');
            $config[$name] = require $file;
        }
        return $config;
    }
}