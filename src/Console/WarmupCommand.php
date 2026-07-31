<?php

declare(strict_types=1);

namespace Aicrion\Container\Console;

use Aicrion\Container\Container;

/**
 * Pre-resolves and compiles all class-backed registered definitions,
 * writing a compiled container to the given cache path. Intended to
 * be run as a deploy-time build step (see bin/container-warmup).
 */
final class WarmupCommand
{
    public function __construct(
        private readonly Container $container
    ) {}

    public function run(string $outputFile, string $className = 'CompiledContainer'): int
    {
        $this->container->compile($outputFile, $className);

        fwrite(STDOUT, sprintf("Compiled container written to %s%s", $outputFile, PHP_EOL));

        return 0;
    }
}
