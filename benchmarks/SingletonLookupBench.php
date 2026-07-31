<?php

declare(strict_types=1);

namespace Aicrion\Container\Benchmarks;

use Aicrion\Container\Container;
use Aicrion\Container\Tests\Database;
use PhpBench\Attributes as Bench;

#[Bench\BeforeMethods('setUp')]
final class SingletonLookupBench
{
    private Container $container;

    public function setUp(): void
    {
        $this->container = new Container();
        $this->container->singleton(Database::class);
        $this->container->make(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchLookupCachedSingleton(): void
    {
        $this->container->make(Database::class);
    }
}
