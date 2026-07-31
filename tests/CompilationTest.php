<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Compilation\ContainerCompiler;

final class CompilationTest extends TestCase
{
    public function test_compiler_generates_valid_php_source(): void
    {
        $container = new Container();
        $container->singleton(Database::class);

        $compiler = new ContainerCompiler($container);
        $source = $compiler->generate('CompiledContainerForTest');

        $this->assertStringContainsString('final class CompiledContainerForTest', $source);
        $this->assertStringContainsString('CompiledContainerInterface', $source);
    }

    public function test_compiled_container_resolves_registered_service(): void
    {
        $container = new Container();
        $container->singleton(Database::class);

        $file = sys_get_temp_dir() . '/compiled_container_test_' . uniqid() . '.php';
        $container->compile($file, 'CompiledContainerRuntimeTest');

        require $file;
        $compiled = new \CompiledContainerRuntimeTest();

        $this->assertTrue($compiled->canResolve(Database::class));
        $this->assertInstanceOf(Database::class, $compiled->resolve(Database::class, $container));

        unlink($file);
    }
}
