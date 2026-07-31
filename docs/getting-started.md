# Getting Started

Aicrion Container is a dependency injection container for PHP 8.5+. This guide gets you resolving your first service in minutes.

## Minimal example

```php
use Aicrion\Container\Container;

$container = new Container();

class Greeter
{
    public function hello(): string
    {
        return 'Hello from Aicrion Container!';
    }
}

$greeter = $container->make(Greeter::class);
echo $greeter->hello();
```

The container automatically discovers `Greeter` has no dependencies and instantiates it directly. For classes with typed constructor parameters, the container resolves them recursively — see [Dependency Injection](dependency-injection.md).
