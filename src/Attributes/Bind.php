<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class Bind
{
    public function __construct(
        public readonly string $implementation
    ) {}
}
