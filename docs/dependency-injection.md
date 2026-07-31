# Dependency Injection

Aicrion Container supports two complementary injection strategies.

## 1. Constructor injection

```php
class UserService
{
    public function __construct(
        private Logger $logger
    ) {}
}
```

The container inspects the constructor via reflection and resolves each typed parameter automatically.

## 2. Post-construction injection

Constructor-only injection cannot represent every dependency graph — most notably, **circular dependencies**. Aicrion Container introduces `injectDependencies()`, a dedicated lifecycle method invoked immediately after object construction:

```php
use Aicrion\Container\Service;

class UserService extends Service
{
    protected Logger $logger;

    public function injectDependencies(Logger $logger): void
    {
        $this->logger = $logger;
    }
}
```

### Why `injectDependencies()` and not `inject()`?

We evaluated `wire()`, `configure()`, `resolveDependencies()`, and `initializeDependencies()`. `injectDependencies()` was chosen because it is unambiguous, self-documenting, and reads naturally alongside constructor injection — there is no confusion with generic configuration or resolution terminology.

## Circular dependencies

When Service A depends on Service B and vice versa, the container:

1. Instantiates A (via constructor), registering it in an internal "building" stack.
2. While resolving A's constructor dependencies (if any) or before calling `injectDependencies()`, begins resolving B.
3. Detects that A is still under construction and hands B a *partial reference* to A.
4. Calls `injectDependencies()` on both A and B once each object exists.
5. Fires `onReady()` on both, now that the graph is fully wired.

This works without proxy generation for any circular pair that uses post-construction injection instead of constructor injection for the cyclical edge.

## Attribute-based injection

```php
use Aicrion\Container\Attributes\Inject;

class ReportService
{
    #[Inject]
    public Database $database;

    #[Inject('logger')]
    public LoggerInterface $logger;
}
```
