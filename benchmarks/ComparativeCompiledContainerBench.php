<?php

declare(strict_types=1);

namespace Aicrion\Container\Benchmarks;

use Aicrion\Container\Compilation\ContainerCompiler;
use Aicrion\Container\Container as AicrionContainer;
use Aicrion\Container\Tests\Database;
use Aicrion\Container\Tests\UserService;
use PhpBench\Attributes as Bench;
use Symfony\Component\DependencyInjection\ContainerBuilder as SymfonyContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * COMPILED resolution comparison: both Aicrion and Symfony are given
 * their ahead-of-time compilation step in setUp() (which runs once,
 * outside the timed benchmark loop), so the timed portion measures
 * only the cost of executing already-generated, reflection-free code.
 *
 * This is the fair counterpart to ComparativeContainerBench -- compare
 * "compiled vs. compiled", not "compiled vs. live reflection".
 *
 * PHP-DI and Laravel are omitted here since neither ships an
 * equivalent ahead-of-time compiled container out of the box.
 *
 * Run with:
 *   vendor/bin/phpbench run benchmarks/ComparativeCompiledContainerBench.php --report=aggregate
 */
#[Bench\BeforeMethods('setUp')]
final class ComparativeCompiledContainerBench
{
    private AicrionContainer $aicrion;

    private SymfonyContainerBuilder $symfony;

    public function setUp(): void
    {
        // Aicrion: generate a compiled container and load it back in.
        $source = new AicrionContainer();
        $source->singleton(Database::class);
        $source->factory(UserService::class);

        if (!class_exists('AicrionCompiledBenchContainer', false)) {
            $compiler = new ContainerCompiler($source);
            $outputFile = sys_get_temp_dir() . '/aicrion_compiled_bench_' . uniqid('', true) . '.php';
            $compiler->compileTo($outputFile, 'AicrionCompiledBenchContainer');
            require $outputFile;
        }

        $this->aicrion = new AicrionContainer();
        $this->aicrion->singleton(Database::class);
        $this->aicrion->factory(UserService::class);
        $this->aicrion->useCompiled(new \AicrionCompiledBenchContainer());

        // Symfony: compile() ahead of time, exactly as intended for production use.
        $this->symfony = new SymfonyContainerBuilder();
        $this->symfony->register(Database::class, Database::class)->setPublic(true);
        $this->symfony->register(UserService::class, UserService::class)
            ->setPublic(true)
            ->setArguments([new Reference(Database::class)]);
        $this->symfony->compile();
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchAicrionCompiledConstructorInjection(): void
    {
        $this->aicrion->make(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchSymfonyCompiledConstructorInjection(): void
    {
        $this->symfony->get(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchAicrionCompiledSingletonLookup(): void
    {
        $this->aicrion->make(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchSymfonyCompiledSingletonLookup(): void
    {
        $this->symfony->get(Database::class);
    }
}
