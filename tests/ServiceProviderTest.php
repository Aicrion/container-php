<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\ServiceProvider;

final class ServiceProviderTest extends TestCase
{
    public function test_register_then_boot_lifecycle(): void
    {
        $container = new Container();
        $events = [];

        $provider = new class($container, $events) extends ServiceProvider {
            public function __construct(Container $container, private array &$events)
            {
                parent::__construct($container);
            }

            public function register(): void
            {
                $this->events[] = 'register';
                $this->container->singleton(Database::class);
            }

            public function boot(): void
            {
                $this->events[] = 'boot';
            }
        };

        $container->register($provider);
        $this->assertSame(['register'], $events);

        $container->boot();
        $this->assertSame(['register', 'boot'], $events);

        $this->assertInstanceOf(Database::class, $container->make(Database::class));
    }
}
