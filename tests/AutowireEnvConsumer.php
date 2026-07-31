<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Autowire;

final class AutowireEnvConsumer
{
    public function __construct(
        #[Autowire(env: 'AICRION_TEST_DSN')] public readonly string $dsn
    ) {}
}
