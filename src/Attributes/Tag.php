<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::IS_REPEATABLE)]
final class Tag
{
    public function __construct(
        public readonly string $name
    ) {}
}
