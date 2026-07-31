<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class ConstructorInjectionTest extends TestCase
{
    public function test_resolves_constructor_dependencies_automatically(): void
    {
        $container = new Container();

        $service = $container->make(UserService::class);

        $this->assertInstanceOf(UserService::class, $service);
        $this->assertInstanceOf(Database::class, $service->database);
    }
}
