# The Container

The `Container` class is the core of the library and implements `Aicrion\Container\ContainerInterface`, which extends PSR-11's `ContainerInterface`.

## Registration methods

| Method | Lifetime | Description |
|---|---|---|
| `singleton($id, $concrete)` | Singleton | Built once, cached for all future requests |
| `factory($id, $concrete)` | Transient | Built fresh on every request |
| `bind($id, $concrete)` | Transient | Alias for `factory()`, semantic clarity |
| `scoped($id, $concrete)` | Scoped | Cached within a resolution scope |
| `lazy($id, $concrete, $lifetime)` | Any | Wrapped in a `LazyProxy`, built on first access |
| `alias($alias, $id)` | — | Maps a name to another service id |
| `tag($tag, ...$ids)` | — | Groups multiple services under a tag |
| `instance($id, $object)` | — | Registers an already-built object |
| `extend($id, $decorator)` | — | Wraps a service with a decorator after resolution |

## Resolution methods

- `get(string $id)` — PSR-11 compliant retrieval.
- `has(string $id)` — PSR-11 compliant existence check.
- `make(string $id, array $parameters = [])` — resolves a service, optionally overriding constructor parameters.
- `call($callable, array $parameters = [])` — invokes any callable, auto-injecting its typed parameters.
