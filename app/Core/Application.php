<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

final class Application
{
    private string $basePath;
    private array $config = [];

    public function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, DIRECTORY_SEPARATOR);
    }

    public function basePath(string $path = ''): string
    {
        return $this->basePath . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : '');
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }

    public function setConfig(array $config): void
    {
        $this->config = $config;
    }

    public function run(): void
    {
        // Bootstrap sequence handled by public/index.php
    }
}