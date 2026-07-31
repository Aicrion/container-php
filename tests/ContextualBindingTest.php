<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class ContextualBindingTest extends TestCase
{
    public function test_contextual_binding_overrides_dependency_for_specific_class(): void
    {
        $container = new Container();
        $container->bind(LoggerInterface::class, FileLogger::class);

        $container->when(ContextualConsumer::class)
            ->needs(LoggerInterface::class)
            ->give(AlternateLogger::class);

        $consumer = $container->make(ContextualConsumer::class);
        $other = $container->make(UserServiceWithLogger::class);

        $this->assertInstanceOf(AlternateLogger::class, $consumer->logger);
        $this->assertInstanceOf(FileLogger::class, $other->logger);
    }
}
