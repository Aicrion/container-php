<?php

declare(strict_types=1);

namespace Aicrion\Container\Benchmarks;

use Aicrion\Container\Container;
use Aicrion\Container\Tests\UserService;
use PhpBench\Attributes as Bench;

#[Bench\BeforeMethods('setUp')]
final class ConstructorInjectionBench
{
    private Container $container;

    public function setUp(): void
    {
        $this->container = new Container();
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchResolveWithConstructorInjection(): void
    {
        $this->container->make(UserService::class);
    }
}
