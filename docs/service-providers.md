# Service Providers

Service providers group related registrations into reusable, shippable modules (e.g. a future `aicrion/container-doctrine` package).

## Defining a provider

```php
use Aicrion\Container\ServiceProvider;

final class DatabaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container->singleton(Connection::class, fn () => new Connection(getenv('DB_DSN')));
    }

    public function boot(): void
    {
        // Safe to resolve other services here -- all providers are registered by now.
        $this->container->make(Connection::class)->ping();
    }
}
```

## Registering and booting

```php
$container->register(DatabaseServiceProvider::class);
$container->register(new LoggingServiceProvider($container));

// After every provider is registered:
$container->boot();
```

`register()` should only bind services — never resolve them, since other providers may not have registered yet. `boot()` runs once, after all providers have registered, so cross-provider dependencies are always safe to resolve there.
