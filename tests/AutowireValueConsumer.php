<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Autowire;

final class AutowireValueConsumer
{
    public function __construct(
        #[Autowire(value: 3600)] public readonly int $ttl
    ) {}
}
