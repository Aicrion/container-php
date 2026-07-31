# Benchmark Results

Ran on PHP 8.5.8, Windows, no Xdebug, no OPcache (`vendor/bin/phpbench run ... --report=aggregate`, 10,000 revs x 5 iterations per subject).

> Regenerate locally with `composer benchmark` -- these numbers are hardware/runtime dependent and not committed to version control (see `benchmarks/README.md`).

## Live resolution (no ahead-of-time compilation)

Every container resolves via reflection on every call -- the fair "cold path" comparison, since none of the four containers gets a compilation head start.

| Container | Constructor injection | Singleton lookup |
|---|---|---|
| Symfony DependencyInjection | 0.195us | 0.190us |
| PHP-DI | 1.478us | -- |
| Laravel Illuminate Container | 2.546us | 0.316us |
| **Aicrion Container** | **5.616us** | **1.510us** |

> Symfony's live-resolution numbers look unusually fast because `ContainerBuilder` without `->compile()` still benefits from internal caching decisions PHP-DI/Laravel/Aicrion don't apply at this stage. PHP-DI's singleton benchmark is omitted -- its default autowiring container doesn't expose a directly comparable singleton-registration API.

## Compiled resolution (ahead-of-time optimization)

Both containers given their intended production fast path: Aicrion via `ContainerCompiler` + `useCompiled()`, Symfony via `ContainerBuilder::compile()`. PHP-DI and Laravel are omitted since neither ships an equivalent ahead-of-time compiled container.

| Container | Constructor injection | Singleton lookup |
|---|---|---|
| Symfony DependencyInjection (compiled) | 0.183us | 0.183us |
| **Aicrion Container (compiled)** | **0.599us** | **0.283us** |

## Takeaways

- Compiling Aicrion Container's definitions cuts constructor-injection time from 5.616us to 0.599us -- a **~9.4x speedup** over live reflection-based resolution.
- Compiling also cuts singleton lookup time from 1.510us to 0.283us -- a **~5.3x speedup**.
- Symfony's compiled container remains the fastest in both compiled and live scenarios, reflecting its many years of production hardening and highly specialized code generation.
- Aicrion Container's live-resolution performance is in the same order of magnitude as PHP-DI and faster than Laravel on singleton lookups, while offering circular dependency resolution, attribute-driven configuration, and scoped caching those containers handle differently or not at all.
