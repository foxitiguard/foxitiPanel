<?php
declare(strict_types=1);

namespace FoxitiPortal\Core\Module;

use FoxitiPortal\Core\Module\ModuleLoader;

/**
 * Class ModuleManager
 *
 * মডিউল লোড এবং রেজিস্টার করার জন্য মডিউল ম্যানেজার।
 */
final class ModuleManager
{
    private array $modules = [];
    private ModuleLoader $loader;

    public function __construct(string $modulesPath, \FoxitiPortal\Core\Database $db)
    {
        $this->loader = new ModuleLoader($modulesPath, $db);
    }

    public function register(ModuleInterface $module): void
    {
        $this->modules[$module->getName()] = $module;
    }

    public function loadAll(): void
    {
        $enabledModules = $this->loader->discoverModules();
        foreach ($enabledModules as $manifest) {
            $name = $manifest['name'] ?? 'Unknown';
            $this->modules[$name] = $manifest;
        }
    }

    public function getModules(): array
    {
        return $this->modules;
    }
}
