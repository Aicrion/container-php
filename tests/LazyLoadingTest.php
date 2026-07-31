<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Lifecycle\LazyProxy;

final class LazyLoadingTest extends TestCase
{
    public function test_lazy_service_is_not_instantiated_until_accessed(): void
    {
        $container = new Container();
        $created = false;

        $container->lazy('db', function () use (&$created) {
            $created = true;

            return new Database();
        });

        $proxy = $container->make('db');

        $this->assertInstanceOf(LazyProxy::class, $proxy);
        $this->assertFalse($created);

        $proxy->connected;

        $this->assertTrue($created);
    }
}
