<?php
declare(strict_types=1);

namespace FoxitiPortal\Core\Module;

use FoxitiPortal\Core\Database;

/**
 * Class ModuleLoader
 *
 * মডিউলগুলো ডাইনামিকভাবে লোড করার জন্য লোডার।
 */
final class ModuleLoader
{
    private string $modulesPath;
    private Database $db;

    public function __construct(string $modulesPath, Database $db)
    {
        $this->modulesPath = $modulesPath;
        $this->db = $db;
    }

    public function discoverModules(): array
    {
        $modules = [];
        if (!is_dir($this->modulesPath)) {
            return $modules;
        }

        $directories = array_filter(glob($this->modulesPath . '/*'), 'is_dir');
        foreach ($directories as $directory) {
            $manifestPath = $directory . '/manifest.php';
            if (file_exists($manifestPath)) {
                $manifest = require $manifestPath;
                $modules[] = $manifest;
            }
        }

        return $modules;
    }
}
