<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

final class ContextualConsumer
{
    public function __construct(
        public readonly LoggerInterface $logger
    ) {}
}
