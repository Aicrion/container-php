<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class CircularDependencyTest extends TestCase
{
    public function test_resolves_circular_dependencies_via_post_construction_injection(): void
    {
        $container = new Container();
        $container->singleton(ServiceA::class);
        $container->singleton(ServiceB::class);

        $a = $container->make(ServiceA::class);

        $this->assertInstanceOf(ServiceB::class, $a->b);
        $this->assertSame($a, $a->b->a);
    }
}
