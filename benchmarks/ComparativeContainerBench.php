<?php

declare(strict_types=1);

namespace Aicrion\Container\Benchmarks;

use Aicrion\Container\Compilation\ContainerCompiler;
use Aicrion\Container\Container as AicrionContainer;
use Aicrion\Container\Tests\Database;
use Aicrion\Container\Tests\UserService;
use DI\ContainerBuilder as PhpDiContainerBuilder;
use Illuminate\Container\Container as LaravelContainer;
use PhpBench\Attributes as Bench;
use Symfony\Component\DependencyInjection\ContainerBuilder as SymfonyContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * LIVE resolution comparison: every container resolves via reflection
 * on every call, with no ahead-of-time compilation. This is the fair
 * baseline comparison, since all four containers pay the same
 * "cold path" cost per resolution.
 *
 * Run with:
 *   vendor/bin/phpbench run benchmarks/ComparativeContainerBench.php --report=aggregate
 */
#[Bench\BeforeMethods('setUp')]
final class ComparativeContainerBench
{
    private AicrionContainer $aicrion;

    private SymfonyContainerBuilder $symfony;

    private \DI\Container $phpDi;

    private LaravelContainer $laravel;

    public function setUp(): void
    {
        // Aicrion (live reflection, no compilation)
        $this->aicrion = new AicrionContainer();
        $this->aicrion->singleton(Database::class);
        $this->aicrion->factory(UserService::class);

        // Symfony DependencyInjection -- intentionally NOT compiled here,
        // so it pays the same live-resolution cost as the others.
        $this->symfony = new SymfonyContainerBuilder();
        $this->symfony->register(Database::class, Database::class)->setPublic(true);
        $this->symfony->register(UserService::class, UserService::class)
            ->setPublic(true)
            ->setArguments([new Reference(Database::class)]);
        // NOTE: no ->compile() call -- see ComparativeCompiledContainerBench
        // for the compiled/optimized comparison.

        // PHP-DI (always resolves live unless explicitly compiled)
        $builder = new PhpDiContainerBuilder();
        $builder->useAutowiring(true);
        $this->phpDi = $builder->build();

        // Laravel Illuminate Container (always resolves live)
        $this->laravel = new LaravelContainer();
        $this->laravel->singleton(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchAicrionConstructorInjection(): void
    {
        $this->aicrion->make(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchSymfonyConstructorInjection(): void
    {
        $this->symfony->get(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchPhpDiConstructorInjection(): void
    {
        $this->phpDi->make(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchLaravelConstructorInjection(): void
    {
        $this->laravel->make(UserService::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchAicrionSingletonLookup(): void
    {
        $this->aicrion->make(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchSymfonySingletonLookup(): void
    {
        $this->symfony->get(Database::class);
    }

    #[Bench\Revs(10000)]
    #[Bench\Iterations(5)]
    public function benchLaravelSingletonLookup(): void
    {
        $this->laravel->make(Database::class);
    }
}
