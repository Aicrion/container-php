<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class SingletonFactoryTest extends TestCase
{
    public function test_singleton_returns_same_instance(): void
    {
        $container = new Container();
        $container->singleton(Database::class);

        $this->assertSame($container->make(Database::class), $container->make(Database::class));
    }

    public function test_factory_returns_new_instance_each_time(): void
    {
        $container = new Container();
        $container->factory(Database::class);

        $this->assertNotSame($container->make(Database::class), $container->make(Database::class));
    }

    public function test_closure_factory_binding(): void
    {
        $container = new Container();
        $container->singleton('db.connection', fn () => new Database());

        $this->assertInstanceOf(Database::class, $container->make('db.connection'));
    }
}
