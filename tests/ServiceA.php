<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Service;

final class ServiceA extends Service
{
    public ?ServiceB $b = null;

    public function injectDependencies(ServiceB $b): void
    {
        $this->b = $b;
    }
}
