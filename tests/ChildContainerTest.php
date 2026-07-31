<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class ChildContainerTest extends TestCase
{
    public function test_child_container_overrides_parent_binding_without_mutating_it(): void
    {
        $parent = new Container();
        $parent->bind(LoggerInterface::class, FileLogger::class);

        $child = $parent->createChild();
        $child->bind(LoggerInterface::class, AlternateLoggerForChild::class);

        $this->assertInstanceOf(AlternateLoggerForChild::class, $child->make(LoggerInterface::class));
        $this->assertInstanceOf(FileLogger::class, $parent->make(LoggerInterface::class));
    }

    public function test_child_container_inherits_parent_definitions_by_default(): void
    {
        $parent = new Container();
        $parent->singleton(Database::class);

        $child = $parent->createChild();

        $this->assertInstanceOf(Database::class, $child->make(Database::class));
    }
}
