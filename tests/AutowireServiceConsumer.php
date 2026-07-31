<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Autowire;

final class AutowireServiceConsumer
{
    public function __construct(
        #[Autowire(service: 'legacy.logger')] public readonly LoggerInterface $logger
    ) {}
}
