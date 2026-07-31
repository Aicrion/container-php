# Advanced Features

## Pipeline-based resolution

Every `make()` call flows through a `Pipeline` of `Stage` objects:

1. `CacheStage` — short-circuits if a cached singleton/scoped instance exists.
2. `InstantiationStage` — creates the object, detecting circular references.
3. `InjectionStage` — runs post-construction injection.
4. `LifecycleStage` — fires `onReady()`.

Add custom stages:

```php
$container->pipeline()->pipe(new LoggingStage());
```

## Before/after resolve hooks

```php
$container->beforeResolving(function (string $id, Container $container) {
    // e.g. logging, metrics
});

$container->afterResolving(function (mixed $instance, string $id, Container $container) {
    // e.g. validation
});
```

## Dependency graph analyzer

```php
$dot = $container->dependencyGraph()->toDot();
file_put_contents('graph.dot', $dot);
```

## Decorators

```php
$container->extend(Logger::class, function (Logger $logger, Container $c) {
    return new TimestampedLogger($logger);
});
```

## Resettable services

```php
$container->reset(Database::class); // forces re-instantiation on next make()
```
