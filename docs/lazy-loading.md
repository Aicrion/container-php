# Lazy Loading

Lazy services are not instantiated until they are actually used.

```php
$container->lazy(ExpensiveService::class);

$service = $container->make(ExpensiveService::class); // returns a LazyProxy, no work done yet

$service->doSomething(); // ExpensiveService is instantiated here, on first access
```

## How it works

`lazy()` wraps the real factory in a `LazyProxy` — a virtual proxy implementing `__call`, `__get`, `__set`, and `__isset`. The wrapped closure is invoked only on first access, and the resolved instance is cached inside the proxy for the remainder of its lifetime.

## Lazy dependencies

Use `#[Lazy]` on a constructor parameter to lazily inject a dependency without registering the whole service as lazy:

```php
use Aicrion\Container\Attributes\Lazy;

class ReportGenerator
{
    public function __construct(
        #[Lazy] private PdfRenderer $renderer
    ) {}
}
```
