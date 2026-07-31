<?php

declare(strict_types=1);

namespace Aicrion\Container\Definition;

/**
 * Stores bindings that only apply when a specific concrete class
 * is requesting a specific abstract dependency.
 */
final class ContextualBindingRegistry
{
    /** @var array<string, array<string, \Closure|string>> */
    private array $bindings = [];

    public function add(string $concrete, string $abstract, \Closure|string $implementation): void
    {
        $this->bindings[$concrete][$abstract] = $implementation;
    }

    public function has(string $concrete, string $abstract): bool
    {
        return isset($this->bindings[$concrete][$abstract]);
    }

    public function get(string $concrete, string $abstract): \Closure|string|null
    {
        return $this->bindings[$concrete][$abstract] ?? null;
    }
}
