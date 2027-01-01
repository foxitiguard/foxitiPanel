<?php
declare(strict_types=1);

namespace FoxitiPortal\Core;

final class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function set(string $id, callable $factory, bool $singleton = true): void
    {
        $this->bindings[$id] = ['factory' => $factory, 'singleton' => $singleton];
    }

    public function get(string $id): mixed
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }
        if (!isset($this->bindings[$id])) {
            throw new \RuntimeException("Binding not found: $id");
        }
        $value = ($this->bindings[$id]['factory'])($this);
        if ($this->bindings[$id]['singleton']) {
            $this->instances[$id] = $value;
        }
        return $value;
    }

    public function has(string $id): bool
    {
        return isset($this->bindings[$id]) || isset($this->instances[$id]);
    }
}