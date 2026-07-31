<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class TagTest extends TestCase
{
    public function test_tagged_services_are_returned_as_array(): void
    {
        $container = new Container();
        $container->singleton(FileLogger::class);
        $container->tag('loggers', FileLogger::class);

        $tagged = $container->tagged('loggers');

        $this->assertCount(1, $tagged);
        $this->assertInstanceOf(FileLogger::class, $tagged[0]);
    }
}
