<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class AutowireAttributeTest extends TestCase
{
    public function test_autowire_service_overrides_type_hint(): void
    {
        $container = new Container();
        $container->bind(LoggerInterface::class, FileLogger::class);
        $container->instance('legacy.logger', new AutowireAlternateLogger());

        $instance = $container->make(AutowireServiceConsumer::class);

        $this->assertInstanceOf(AutowireAlternateLogger::class, $instance->logger);
    }

    public function test_autowire_env_injects_environment_variable(): void
    {
        putenv('AICRION_TEST_DSN=mysql://test');
        $container = new Container();

        $instance = $container->make(AutowireEnvConsumer::class);

        $this->assertSame('mysql://test', $instance->dsn);
        putenv('AICRION_TEST_DSN');
    }

    public function test_autowire_value_injects_literal(): void
    {
        $container = new Container();

        $instance = $container->make(AutowireValueConsumer::class);

        $this->assertSame(3600, $instance->ttl);
    }

    public function test_autowire_on_property(): void
    {
        $container = new Container();
        $container->instance('legacy.logger', new AutowireAlternateLogger());

        $instance = $container->make(AutowirePropertyConsumer::class);

        $this->assertInstanceOf(AutowireAlternateLogger::class, $instance->logger);
    }
}
