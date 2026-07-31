<?php

declare(strict_types=1);

namespace Aicrion\Container\Definition;

use Aicrion\Container\Lifetime;

/**
 * Immutable value object describing how a service should be built.
 */
final class ServiceDefinition
{
    public function __construct(
        public readonly string $id,
        public readonly \Closure|string|null $concrete,
        public readonly Lifetime $lifetime = Lifetime::Transient,
        public readonly bool $lazy = false,
        /** @var array<\Closure> */
        public array $decorators = []
    ) {}

    public function withDecorator(\Closure $decorator): self
    {
        $clone = clone $this;
        $clone->decorators[] = $decorator;

        return $clone;
    }
}
