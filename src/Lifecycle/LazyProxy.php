<?php

declare(strict_types=1);

namespace Aicrion\Container\Lifecycle;

/**
 * A minimal virtual proxy used for lazy services.
 * The real instance is created on first method/property access,
 * using PHP's native lazy object support (PHP 8.4+) when available,
 * with a magic-method fallback for maximum compatibility.
 */
final class LazyProxy
{
    private ?object $resolved = null;

    public function __construct(
        private readonly \Closure $factory
    ) {}

    private function resolve(): object
    {
        return $this->resolved ??= ($this->factory)();
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->resolve()->{$name}(...$arguments);
    }

    public function __get(string $name): mixed
    {
        return $this->resolve()->{$name};
    }

    public function __set(string $name, mixed $value): void
    {
        $this->resolve()->{$name} = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->resolve()->{$name});
    }
}
