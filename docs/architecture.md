# Architecture

## Design goals

- **No magic without an escape hatch.** Reflection-based auto-resolution is the default, but every behavior can be overridden with explicit definitions.
- **Circular dependencies are a first-class use case**, not an edge case handled via bolted-on proxies.
- **Pipeline over monolith.** Resolution is a sequence of small, replaceable stages instead of one large method.

## Module map

| Namespace | Responsibility |
|---|---|
| `Aicrion\Container` | Core `Container`, `ContainerInterface`, `Service`, `Lifetime` |
| `Aicrion\Container\Attributes` | `#[Inject]`, `#[Bind]`, `#[Tag]`, `#[Lazy]`, `#[Singleton]`, `#[Factory]` |
| `Aicrion\Container\Definition` | `ServiceDefinition` value object |
| `Aicrion\Container\Pipeline` | `Pipeline`, `Stage`, `ResolutionContext`, built-in stages |
| `Aicrion\Container\Lifecycle` | `LazyProxy`, `DependencyGraph` |
| `Aicrion\Container\Exceptions` | Developer-friendly exception hierarchy |

## Resolution flow

```
make(id)
  -> resolveAlias(id)
  -> beforeResolving hooks
  -> Pipeline::process()
       -> CacheStage
       -> InstantiationStage (circular-safe)
       -> InjectionStage (injectDependencies)
       -> LifecycleStage (onReady)
  -> decorators (extend)
  -> cache if singleton/scoped
  -> afterResolving hooks
```
