# Service Lifecycle

Every service resolved through the container passes through a well-defined lifecycle.

## The five phases

1. **instantiate()** — the object is created; constructor injection happens here.
2. **injectDependencies()** — post-construction injection (safe for circular graphs).
3. **property injection** — `#[Inject]`-annotated properties are populated.
4. **onReady()** — a one-time hook fired after all injection completes.
5. **ready state** — the service is fully wired and safe to use.

## A note on `injectDependencies()` signatures

`Service` intentionally does **not** declare `injectDependencies()` with a fixed signature. PHP forbids a subclass from adding new *required* parameters to an inherited method (it would break Liskov substitution and is a fatal error at compile time). Since every service needs different dependencies, the container instead detects `injectDependencies()` via reflection at runtime and calls it with whatever typed parameters you declare -- there is no method to satisfy on the base class, so you're free to write:

```php
class ServiceA extends Service
{
    public function injectDependencies(ServiceB $b): void
    {
        $this->b = $b;
    }
}
```

## Why `onReady()`?

We evaluated `boot()`, `initialize()`, `afterInjection()`, and `setup()`. `onReady()` was selected because it describes a *state transition* rather than an *action*, which better matches its role: signaling "this object's dependency graph is now complete," rather than implying manual setup work.

```php
use Aicrion\Container\Service;

class CacheWarmer extends Service
{
    protected Database $database;

    public function injectDependencies(Database $database): void
    {
        $this->database = $database;
    }

    public function onReady(): void
    {
        $this->database->connected or throw new \RuntimeException('Database not ready');
    }
}
```

`onReady()` is guaranteed to run exactly once, even if the service is referenced multiple times during a circular resolution.
