<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Service;

final class LifecycleTracker extends Service
{
    public bool $onReadyCalled = false;

    public function onReady(): void
    {
        $this->onReadyCalled = true;
    }
}
