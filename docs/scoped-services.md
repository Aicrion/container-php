# Scoped Services

Scoped services live for the duration of a defined `Scope` (e.g. one HTTP request, one queue job) and are automatically released when that scope is garbage collected — no manual `reset()` required.

```php
use Aicrion\Container\Scope;

$container->scoped(RequestContext::class);

$scope = new Scope('http-request');

$container->withScope($scope, function (Container $c) {
    $a = $c->make(RequestContext::class);
    $b = $c->make(RequestContext::class);

    assert($a === $b); // same instance within the scope
});

// Once $scope goes out of scope and is garbage collected,
// its cached instances are released automatically via WeakMap.
```

This differs from `singleton()`, which is cached for the lifetime of the container itself, and from `factory()`, which is never cached.
