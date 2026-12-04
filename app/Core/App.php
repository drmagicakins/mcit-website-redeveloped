<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimal dependency-injection container.
 * Services are registered as lazy factories and resolved by class name.
 * Keeps wiring in one place without a framework.
 */
final class App
{
    private static ?App $instance = null;

    /** @var array<string,callable> */
    private array $bindings = [];

    /** @var array<string,mixed> */
    private array $instances = [];

    public static function get(): App
    {
        return self::$instance ??= new self();
    }

    public function bind(string $id, callable $factory, bool $singleton = true): self
    {
        $this->bindings[$id] = $factory;
        if (!$singleton) {
            unset($this->instances[$id]);
        }
        return $this;
    }

    public function instance(string $id, mixed $instance): self
    {
        $this->instances[$id] = $instance;
        return $this;
    }

    public function make(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }
        if (!isset($this->bindings[$id])) {
            // Auto-resolve a class that has no explicit factory.
            if (class_exists($id)) {
                return $this->instances[$id] = new $id($this);
            }
            throw new \RuntimeException('Service not bound: ' . $id);
        }
        return $this->instances[$id] = ($this->bindings[$id])($this);
    }

    public function has(string $id): bool
    {
        return isset($this->instances[$id]) || isset($this->bindings[$id]) || class_exists($id);
    }
}
