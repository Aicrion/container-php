<?php

declare(strict_types=1);

namespace Aicrion\Container\Compilation;

use Aicrion\Container\Container;

/**
 * Contract implemented by generated compiled container classes.
 * Compiled containers provide reflection-free factories for a fixed
 * set of service ids, determined at compile time.
 */
interface CompiledContainerInterface
{
    public function canResolve(string $id): bool;

    public function resolve(string $id, Container $container): mixed;
}
