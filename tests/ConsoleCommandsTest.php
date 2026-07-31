<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Console\InspectCommand;
use Aicrion\Container\Console\WarmupCommand;

final class ConsoleCommandsTest extends TestCase
{
    public function test_inspect_command_lists_definitions(): void
    {
        $container = new Container();
        $container->singleton(Database::class);

        $command = new InspectCommand($container);
        $lines = $command->listDefinitions();

        $this->assertNotEmpty($lines);
        $this->assertStringContainsString(Database::class, $lines[0]);
    }

    public function test_warmup_command_writes_compiled_file(): void
    {
        $container = new Container();
        $container->singleton(Database::class);

        $file = sys_get_temp_dir() . '/warmup_test_' . uniqid() . '.php';
        $command = new WarmupCommand($container);
        $command->run($file, 'WarmupTestCompiled');

        $this->assertFileExists($file);
        unlink($file);
    }
}
