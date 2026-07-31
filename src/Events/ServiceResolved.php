<?php

declare(strict_types=1);

namespace Aicrion\Container\Events;

use Aicrion\Container\Container;

/**
 * Dispatched immediately after a service is resolved.
 */
final class ServiceResolved
{
    public function __construct(
        public readonly string $id,
        public readonly mixed $instance,
        public readonly Container $container
    ) {}
}
