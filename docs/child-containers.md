# Child Containers & Contextual Binding

## Child containers

Child containers inherit all definitions from their parent but can override bindings locally, without mutating the parent — useful for per-request, per-tenant, or per-test scopes.

```php
$app = new Container();
$app->bind(LoggerInterface::class, FileLogger::class);

$request = $app->createChild();
$request->bind(LoggerInterface::class, RequestScopedLogger::class);

$request->make(LoggerInterface::class); // RequestScopedLogger
$app->make(LoggerInterface::class);     // FileLogger (unaffected)
```

Child containers can be nested indefinitely via `$child->createChild()`.

## Contextual binding

Sometimes different consumers of the same interface need different implementations. Contextual binding lets you override a dependency only when it's requested by a specific concrete class:

```php
$container->bind(LoggerInterface::class, FileLogger::class);

$container->when(PaymentService::class)
    ->needs(LoggerInterface::class)
    ->give(AuditLogger::class);

$container->make(PaymentService::class); // receives AuditLogger
$container->make(ReportService::class);  // receives FileLogger (default)
```

`give()` also accepts a closure for full control:

```php
$container->when(PaymentService::class)
    ->needs(LoggerInterface::class)
    ->give(fn (Container $c) => new AuditLogger($c->make(Database::class)));
```
