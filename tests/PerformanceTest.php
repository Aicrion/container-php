<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class PerformanceTest extends TestCase
{
    public function test_resolves_many_transient_services_quickly(): void
    {
        $container = new Container();
        $container->factory(Database::class);

        $start = hrtime(true);

        for ($i = 0; $i < 5000; $i++) {
            $container->make(Database::class);
        }

        $elapsedMs = (hrtime(true) - $start) / 1_000_000;

        $this->assertLessThan(500, $elapsedMs, 'Resolving 5000 transient services should take under 500ms.');
    }

    public function test_singleton_lookup_is_fast_after_first_resolution(): void
    {
        $container = new Container();
        $container->singleton(Database::class);
        $container->make(Database::class);

        $start = hrtime(true);

        for ($i = 0; $i < 5000; $i++) {
            $container->make(Database::class);
        }

        $elapsedMs = (hrtime(true) - $start) / 1_000_000;

        $this->assertLessThan(100, $elapsedMs, 'Cached singleton lookups should be very fast.');
    }
}
