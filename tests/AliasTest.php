<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class AliasTest extends TestCase
{
    public function test_alias_resolves_to_bound_implementation(): void
    {
        $container = new Container();
        $container->bind(LoggerInterface::class, FileLogger::class);
        $container->alias('logger', LoggerInterface::class);

        $logger = $container->make('logger');

        $this->assertInstanceOf(FileLogger::class, $logger);
        $this->assertSame('file: hi', $logger->log('hi'));
    }
}
