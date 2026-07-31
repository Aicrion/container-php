<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Service;

final class ServiceB extends Service
{
    public ?ServiceA $a = null;

    public function injectDependencies(ServiceA $a): void
    {
        $this->a = $a;
    }
}
