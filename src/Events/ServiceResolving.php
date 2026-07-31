<?php

declare(strict_types=1);

namespace Aicrion\Container\Events;

use Aicrion\Container\Container;

/**
 * Dispatched immediately before a service is resolved.
 */
final class ServiceResolving
{
    public function __construct(
        public readonly string $id,
        public readonly Container $container
    ) {}
}
