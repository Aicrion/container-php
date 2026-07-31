# Container Compilation

For production environments, Aicrion Container can compile all class-backed singleton/factory definitions into a flat, reflection-free PHP file, dramatically reducing cold-start resolution cost.

## Generating a compiled container

```php
$container->compile(__DIR__ . '/var/cache/CompiledContainer.php');
```

This inspects every registered definition and, for each one that is class-backed (not a closure) and has a fully type-hinted constructor, generates a static factory function with no reflection calls.

## Using the compiled container at runtime

```php
require __DIR__ . '/var/cache/CompiledContainer.php';

$container = new Aicrion\Container\Container();
$container->useCompiled(new CompiledContainer());

// Registered services resolve via the compiled factories.
// Anything not compiled (closures, autowired classes, lazy services)
// transparently falls back to normal reflection-based resolution.
$service = $container->make(UserService::class);
```

## What gets compiled

| Definition type | Compiled? |
|---|---|
| Class-backed `singleton()` / `factory()` / `scoped()` with typed constructor | Yes |
| Closure-backed definitions | No (resolved at runtime as before) |
| Lazy definitions (`lazy()`) | No (always resolved dynamically) |
| Constructors with untyped/scalar parameters without defaults | No (falls back to runtime resolution) |

Compilation never changes behavior — services that cannot be safely compiled are simply skipped, and the live `Container` resolves them exactly as it would without a compiled container. Regenerate the compiled file whenever your service definitions change (e.g. as a deploy-time build step).
