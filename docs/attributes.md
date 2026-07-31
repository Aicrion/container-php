# Attributes

Aicrion Container ships with a small set of focused attributes.

| Attribute | Target | Purpose |
|---|---|---|
| `#[Inject]` | Property, Parameter | Marks a property/parameter for automatic resolution; accepts an optional service id |
| `#[Singleton]` | Class | Documents/marks a class as intended to be registered as a singleton |
| `#[Factory]` | Class | Documents/marks a class as intended to be registered as a factory |
| `#[Bind(Impl::class)]` | Class | Binds an interface/abstract class to a concrete implementation |
| `#[Tag('name')]` | Class | Automatically tags the class when instantiated (repeatable) |
| `#[Lazy]` | Class, Property, Parameter | Wraps the target in a `LazyProxy` |
| `#[Autowire]` | Property, Parameter | Overrides default type-hint resolution: bind a specific service id, an env var, or a literal value |
| `#[Autoconfigure]` | Interface, Abstract class | Auto-applies tags/singleton lifetime to every implementing class |

```php
use Aicrion\Container\Attributes\{Bind, Tag};

#[Bind(FileLogger::class)]
interface LoggerInterface {}

#[Tag('event_listener')]
final class PaymentHandler implements HandlerInterface {}
```


## Autowire: fine-grained overrides

`#[Autowire]` lets you override default type-hint resolution for a specific parameter or property — useful for binding a named service, an environment variable, or a literal scalar value without registering a global binding.

```php
use Aicrion\Container\Attributes\Autowire;

final class PaymentService
{
    public function __construct(
        #[Autowire(service: 'legacy.logger')] private LoggerInterface $logger,
        #[Autowire(env: 'DATABASE_URL', default: 'sqlite::memory:')] private string $dsn,
        #[Autowire(value: 3600)] private int $cacheTtl,
    ) {}
}
```

It also works on properties:

```php
final class ReportService
{
    #[Autowire(service: 'legacy.logger')]
    public LoggerInterface $logger;
}
```

Resolution order for a parameter/property is: `#[Autowire]` (if present) → `#[Inject]` → type-hint autowiring → default value.

## Autoconfigure: interface-driven configuration

`#[Autoconfigure]` is declared once on an interface or abstract class and automatically applies tags and/or singleton lifetime to every class that implements or extends it — no need to tag each implementation manually.

```php
use Aicrion\Container\Attributes\Autoconfigure;

#[Autoconfigure(tags: ['event_listener'], singleton: true)]
interface ListenerInterface
{
}

final class PaymentListener implements ListenerInterface
{
}

final class ShipmentListener implements ListenerInterface
{
}
```

The first time each listener is resolved, it is automatically tagged `event_listener` and registered as a singleton:

```php
$container->bind(PaymentListener::class);
$container->bind(ShipmentListener::class);

$container->make(PaymentListener::class);
$container->make(ShipmentListener::class);

$listeners = $container->tagged('event_listener'); // both listeners, no manual tag() calls
```
