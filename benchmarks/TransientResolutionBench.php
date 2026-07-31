<?php

declare(strict_types=1);

namespace Aicrion\Container\Benchmarks;

use Aicrion\Container\Container;
use Aicrion\Container\Tests\Database;
use PhpBench\Attributes as Bench;

#[Bench\BeforeMethods('setUp')]
final class TransientResolutionBench
{
    private Container $container;

    public function setUp(): void
    {
        $this->container = new Container();
        $this->container->factory(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchResolveTransient(): void
    {
        $this->container->make(Database::class);
    }
}
