<?php

declare(strict_types=1);

namespace Aicrion\Container\Console;

use Aicrion\Container\Container;

/**
 * A minimal, dependency-free CLI helper for inspecting a container's
 * dependency graph and registered definitions. Intended to be wired
 * into a project's own CLI entry point (see bin/container-inspect).
 */
final class InspectCommand
{
    public function __construct(
        private readonly Container $container
    ) {}

    public function graphAsDot(): string
    {
        return $this->container->dependencyGraph()->toDot();
    }

    /** @return array<string> */
    public function listDefinitions(): array
    {
        $lines = [];

        foreach ($this->container->definitions() as $id => $definition) {
            $concrete = $definition->concrete instanceof \Closure ? '<closure>' : ($definition->concrete ?? $id);
            $lines[] = sprintf(
                '%s => %s [%s%s]',
                $id,
                $concrete,
                $definition->lifetime->value,
                $definition->lazy ? ', lazy' : ''
            );
        }

        sort($lines);

        return $lines;
    }

    /** @return array<string> */
    public function listAliases(): array
    {
        $lines = [];

        foreach ($this->container->aliasMap() as $alias => $target) {
            $lines[] = sprintf('%s -> %s', $alias, $target);
        }

        sort($lines);

        return $lines;
    }

    public function run(array $argv): int
    {
        $mode = $argv[1] ?? 'definitions';

        match ($mode) {
            'graph' => print($this->graphAsDot() . PHP_EOL),
            'aliases' => print(implode(PHP_EOL, $this->listAliases()) . PHP_EOL),
            default => print(implode(PHP_EOL, $this->listDefinitions()) . PHP_EOL),
        };

        return 0;
    }
}
