# Benchmarks

This directory contains [PHPBench](https://phpbench.readthedocs.io/) benchmarks comparing Aicrion Container against Symfony DependencyInjection, PHP-DI, and Laravel Container across common resolution scenarios.

## Running the benchmarks

```bash
composer install
composer benchmark
```

Or directly:

```bash
vendor/bin/phpbench run benchmarks --report=aggregate
```

To run only the comparative suite against Symfony DI, PHP-DI, and Laravel Container:

```bash
vendor/bin/phpbench run benchmarks/ComparativeContainerBench.php --report=aggregate
```

> **Note:** `--report=aggregate` refers to PHPBench's built-in report -- do not redefine a custom report named `aggregate` in `phpbench.json` that extends itself, as this causes infinite recursion in `ConfigurableRegistry::resolveConfig()` and will exhaust PHP's memory limit.

## Scenarios covered

| Benchmark | Description |
|---|---|
| `TransientResolutionBench` | Resolving a simple no-dependency class 10,000 times |
| `ConstructorInjectionBench` | Resolving a class with 3 typed constructor dependencies |
| `SingletonLookupBench` | Repeated lookups of an already-cached singleton |
| `CompiledContainerBench` | Resolution via a compiled container vs. reflection-based resolution |
| `CircularDependencyBench` | Resolving a pair of services with post-construction circular injection |
| `ComparativeContainerBench` | Aicrion vs. Symfony DI, PHP-DI, and Laravel Container on the same constructor injection and singleton lookup scenarios |

## Publishing results

Run `vendor/bin/phpbench run benchmarks --report=aggregate --output=markdown --file=benchmarks/RESULTS.md` after any significant change to `Container.php` or the pipeline stages, and include the updated results in your pull request.
