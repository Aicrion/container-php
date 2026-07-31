<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class LifecycleTest extends TestCase
{
    public function test_on_ready_is_called_once_after_injection(): void
    {
        $container = new Container();

        $service = $container->make(LifecycleTracker::class);

        $this->assertTrue($service->onReadyCalled);
        $this->assertTrue($service->isReady());
    }
}
