<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class AttributeInjectionTest extends TestCase
{
    public function test_inject_attribute_resolves_property(): void
    {
        $container = new Container();

        $instance = $container->make(WithInjectAttribute::class);

        $this->assertInstanceOf(Database::class, $instance->database);
    }
}
