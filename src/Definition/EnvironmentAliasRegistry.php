<?php

declare(strict_types=1);

namespace Aicrion\Container\Definition;

/**
 * Stores aliases that resolve differently depending on the active
 * environment (e.g. "dev", "test", "prod"), avoiding scattered
 * if-statements around alias registration.
 */
final class EnvironmentAliasRegistry
{
    /** @var array<string, array<string, string>> */
    private array $aliases = [];

    public function add(string $alias, string $environment, string $target): void
    {
        $this->aliases[$alias][$environment] = $target;
    }

    public function resolve(string $alias, string $environment): ?string
    {
        return $this->aliases[$alias][$environment] ?? $this->aliases[$alias]['default'] ?? null;
    }

    public function has(string $alias): bool
    {
        return isset($this->aliases[$alias]);
    }
}
