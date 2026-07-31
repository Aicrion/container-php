# CLI Tools

Aicrion Container ships two optional CLI commands under `bin/`, useful for debugging and production build steps.

## container-inspect

Lists registered definitions, aliases, or exports the dependency graph as Graphviz DOT.

```bash
vendor/bin/container-inspect definitions
vendor/bin/container-inspect aliases
vendor/bin/container-inspect graph > graph.dot
```

## container-warmup

Compiles the container ahead of time (see [Compilation](compilation.md)), intended as a deploy-time build step.

```bash
vendor/bin/container-warmup var/cache/CompiledContainer.php
```

Both commands look for a `container.bootstrap.php` file at your project root (or the path in `AICRION_CONTAINER_BOOTSTRAP`) that must return a fully configured `Container` instance:

```php
<?php
// container.bootstrap.php
$container = new Aicrion\Container\Container();
$container->register(App\Providers\AppServiceProvider::class);
$container->boot();

return $container;
```
