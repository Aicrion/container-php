<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Exceptions\ServiceNotFoundException;
use Aicrion\Container\Exceptions\CannotResolveParameterException;

final class ExceptionTest extends TestCase
{
    public function test_throws_service_not_found_exception(): void
    {
        $container = new Container();

        $this->expectException(ServiceNotFoundException::class);

        $container->make('nonexistent.service.id.for.test');
    }

    public function test_throws_cannot_resolve_parameter_exception(): void
    {
        $container = new Container();

        $this->expectException(CannotResolveParameterException::class);

        $container->call(function (string $required) {
        });
    }
}
