<?php
declare(strict_types=1);

class PluginManager
{
    private string $pluginsPath;
    private array $hooks = [];

    public function __construct(string $pluginsPath)
    {
        $this->pluginsPath = $pluginsPath;
    }

    public function registerHook(string $hook, callable $callback): void
    {
        $this->hooks[$hook][] = $callback;
    }

    public function trigger(string $hook, mixed $payload = null): mixed
    {
        if (!isset($this->hooks[$hook])) {
            return $payload;
        }
        foreach ($this->hooks[$hook] as $callback) {
            $payload = $callback($payload);
        }
        return $payload;
    }

    public function loadAll(): void
    {
        if (!is_dir($this->pluginsPath)) {
            return;
        }
        foreach (glob($this->pluginsPath . '/*.php') as $file) {
            if (basename($file) === 'PluginManager.php') {
                continue;
            }
            require $file;
        }
    }
}
