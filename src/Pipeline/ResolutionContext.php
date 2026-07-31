<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline;

use Aicrion\Container\Container;

/**
 * Mutable context object passed through the resolution pipeline.
 */
final class ResolutionContext
{
    public mixed $instance = null;
    public bool $resolvedFromCache = false;

    /** @var array<string> */
    public array $chain = [];

    public function __construct(
        public readonly Container $container,
        public readonly string $id,
        public array $parameters = []
    ) {}
}
