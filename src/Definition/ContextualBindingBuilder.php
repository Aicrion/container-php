<?php

declare(strict_types=1);

namespace Aicrion\Container\Definition;

use Aicrion\Container\Container;

/**
 * Fluent builder returned by Container::when().
 *
 * Usage:
 *   $container->when(ReportService::class)
 *       ->needs(LoggerInterface::class)
 *       ->give(FileLogger::class);
 */
final class ContextualBindingBuilder
{
    private string $needs = '';

    public function __construct(
        private readonly Container $container,
        private readonly string $concrete
    ) {}

    public function needs(string $abstract): static
    {
        $this->needs = $abstract;

        return $this;
    }

    public function give(\Closure|string $implementation): void
    {
        $this->container->addContextualBinding($this->concrete, $this->needs, $implementation);
    }
}
