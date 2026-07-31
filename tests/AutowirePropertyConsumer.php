<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Autowire;

final class AutowirePropertyConsumer
{
    #[Autowire(service: 'legacy.logger')]
    public LoggerInterface $logger;
}
