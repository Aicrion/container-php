<?php

declare(strict_types=1);

namespace Aicrion\Container;

use Aicrion\Container\Attributes\Autoconfigure;
use Aicrion\Container\Attributes\Autowire;
use Aicrion\Container\Attributes\Bind;
use Aicrion\Container\Attributes\Inject;
use Aicrion\Container\Attributes\Lazy;
use Aicrion\Container\Attributes\Singleton as SingletonAttribute;
use Aicrion\Container\Attributes\Tag as TagAttribute;
use Aicrion\Container\Definition\ServiceDefinition;
use Aicrion\Container\Definition\ContextualBindingBuilder;
use Aicrion\Container\Definition\ContextualBindingRegistry;
use Aicrion\Container\Definition\EnvironmentAliasRegistry;
use Aicrion\Container\Compilation\ContainerCompiler;
use Aicrion\Container\Compilation\CompiledContainerInterface;
use Aicrion\Container\Exceptions\CannotResolveParameterException;
use Aicrion\Container\Exceptions\InvalidServiceDefinitionException;
use Aicrion\Container\Exceptions\ServiceNotFoundException;
use Aicrion\Container\Lifecycle\DependencyGraph;
use Aicrion\Container\Lifecycle\LazyProxy;
use Aicrion\Container\Lifecycle\ScopedCache;
use Aicrion\Container\Events\EventDispatcherInterface;
use Aicrion\Container\Events\NullEventDispatcher;
use Aicrion\Container\Events\ServiceResolving;
use Aicrion\Container\Events\ServiceResolved;
use Aicrion\Container\Pipeline\Pipeline;
use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stages\CacheStage;
use Aicrion\Container\Pipeline\Stages\InjectionStage;
use Aicrion\Container\Pipeline\Stages\InstantiationStage;
use Aicrion\Container\Pipeline\Stages\LifecycleStage;

/**
 * Aicrion\Container - a modern, PSR-11 compatible dependency injection
 * container with pipeline-based resolution, post-construction injection
 * for circular dependency graphs, lazy loading, tags, and attributes.
 */
final class Container implements ContainerInterface
{
    /** @var array<string, ServiceDefinition> */
    private array $definitions = [];

    /** @var array<string, object> */
    private array $instances = [];

    /** @var array<string, string> */
    private array $aliases = [];

    /** @var array<string, array<string>> */
    private array $tags = [];

    /** @var array<string> */
    private array $buildingStack = [];

    /** @var array<string, object> */
    private array $partialInstances = [];

    /** @var array<\Closure> */
    private array $beforeResolveHooks = [];

    /** @var array<\Closure> */
    private array $afterResolveHooks = [];

    private Pipeline $pipeline;

    private DependencyGraph $graph;

    private ContextualBindingRegistry $contextualBindings;

    private ?CompiledContainerInterface $compiled = null;

    private ServiceProviderRegistry $providers;

    private ScopedCache $scopedCache;

    private ?Scope $activeScope = null;

    private EnvironmentAliasRegistry $environmentAliases;

    private string $environment = 'default';

    private EventDispatcherInterface $events;

    public function __construct()
    {
        $this->graph = new DependencyGraph();
        $this->contextualBindings = new ContextualBindingRegistry();
        $this->providers = new ServiceProviderRegistry($this);
        $this->scopedCache = new ScopedCache();
        $this->environmentAliases = new EnvironmentAliasRegistry();
        $this->events = new NullEventDispatcher();
        $this->pipeline = new Pipeline();
        $this->pipeline->through([
            new CacheStage(),
            new InstantiationStage(),
            new InjectionStage(),
            new LifecycleStage(),
        ]);

        $this->instance(Container::class, $this);
        $this->alias(ContainerInterface::class, Container::class);
    }

    // ---------------------------------------------------------------
    // Registration API
    // ---------------------------------------------------------------

    public function singleton(string $id, \Closure|string|null $concrete = null): static
    {
        $this->definitions[$id] = new ServiceDefinition($id, $concrete ?? $id, Lifetime::Singleton);

        return $this;
    }

    public function factory(string $id, \Closure|string|null $concrete = null): static
    {
        $this->definitions[$id] = new ServiceDefinition($id, $concrete ?? $id, Lifetime::Transient);

        return $this;
    }

    public function bind(string $id, \Closure|string|null $concrete = null): static
    {
        $this->definitions[$id] = new ServiceDefinition($id, $concrete ?? $id, Lifetime::Transient);

        return $this;
    }

    public function scoped(string $id, \Closure|string|null $concrete = null): static
    {
        $this->definitions[$id] = new ServiceDefinition($id, $concrete ?? $id, Lifetime::Scoped);

        return $this;
    }

    public function lazy(string $id, \Closure|string|null $concrete = null, Lifetime $lifetime = Lifetime::Singleton): static
    {
        $this->definitions[$id] = new ServiceDefinition($id, $concrete ?? $id, $lifetime, lazy: true);

        return $this;
    }

    public function alias(string $alias, string $id): static
    {
        $this->aliases[$alias] = $id;

        return $this;
    }

    public function tag(string $tag, string ...$ids): static
    {
        foreach ($ids as $id) {
            $this->tags[$tag][] = $id;
        }

        return $this;
    }

    public function tagged(string $tag): array
    {
        $ids = $this->tags[$tag] ?? [];

        return array_map(fn (string $id) => $this->get($id), $ids);
    }

    public function extend(string $id, \Closure $decorator): static
    {
        $id = $this->resolveAlias($id);

        if (!isset($this->definitions[$id])) {
            throw new InvalidServiceDefinitionException(
                sprintf('Cannot extend "%s": no service definition found. Register it first.', $id)
            );
        }

        $this->definitions[$id] = $this->definitions[$id]->withDecorator($decorator);

        return $this;
    }

    public function instance(string $id, object $instance): static
    {
        $this->instances[$id] = $instance;

        return $this;
    }

    public function reset(string $id): static
    {
        $id = $this->resolveAlias($id);
        unset($this->instances[$id]);

        return $this;
    }

    // ---------------------------------------------------------------
    // Environment-aware aliases
    // ---------------------------------------------------------------

    /**
     * Sets the active environment (e.g. "dev", "test", "prod") used to
     * resolve environment-aware aliases registered via aliasForEnvironment().
     */
    public function setEnvironment(string $environment): static
    {
        $this->environment = $environment;

        return $this;
    }

    public function environment(): string
    {
        return $this->environment;
    }

    /**
     * Registers an alias that resolves to a different target depending
     * on the active environment. Use "default" as a fallback environment.
     *
     * @example
     *   $container->aliasForEnvironment(MailerInterface::class, 'prod', SmtpMailer::class);
     *   $container->aliasForEnvironment(MailerInterface::class, 'default', LogMailer::class);
     */
    public function aliasForEnvironment(string $alias, string $environment, string $target): static
    {
        $this->environmentAliases->add($alias, $environment, $target);

        return $this;
    }

    // ---------------------------------------------------------------
    // Scoped resolution (WeakMap-backed)
    // ---------------------------------------------------------------

    /**
     * Runs the given callback with an active Scope. Any Lifetime::Scoped
     * service resolved inside the callback is cached against that Scope
     * via a WeakMap, so it is automatically released once the Scope
     * object is garbage collected -- no manual reset() required.
     */
    public function withScope(Scope $scope, \Closure $callback): mixed
    {
        $previous = $this->activeScope;
        $this->activeScope = $scope;

        try {
            return $callback($this);
        } finally {
            $this->activeScope = $previous;
        }
    }

    /** @internal used by the pipeline to read/write scoped instances */
    public function activeScope(): ?Scope
    {
        return $this->activeScope;
    }

    /** @internal */
    public function scopedCache(): ScopedCache
    {
        return $this->scopedCache;
    }

    // ---------------------------------------------------------------
    // Contextual binding
    // ---------------------------------------------------------------

    /**
     * Begin a contextual binding: override a dependency only when it is
     * requested by a specific concrete class.
     *
     * @example
     *   $container->when(ReportService::class)
     *       ->needs(LoggerInterface::class)
     *       ->give(FileLogger::class);
     */
    // ---------------------------------------------------------------
    // Service providers
    // ---------------------------------------------------------------

    /** @param class-string<ServiceProvider>|ServiceProvider $provider */
    public function register(string|ServiceProvider $provider): static
    {
        $this->providers->add($provider);

        return $this;
    }

    /**
     * Boots all registered providers. Call once, after every
     * register() call for every provider has been made.
     */
    public function boot(): static
    {
        $this->providers->boot();

        return $this;
    }

    public function when(string $concrete): ContextualBindingBuilder
    {
        return new ContextualBindingBuilder($this, $concrete);
    }

    /** @internal used by ContextualBindingBuilder */
    public function addContextualBinding(string $concrete, string $abstract, \Closure|string $implementation): void
    {
        $this->contextualBindings->add($concrete, $abstract, $implementation);
    }

    // ---------------------------------------------------------------
    // Child containers
    // ---------------------------------------------------------------

    /**
     * Creates an isolated child container that inherits all definitions
     * from this container but can override bindings locally without
     * mutating the parent (useful for per-request or per-tenant scopes).
     */
    public function createChild(): ChildContainer
    {
        return new ChildContainer($this);
    }

    /** @internal used by ChildContainer to check for local-only overrides */
    public function hasOwnDefinition(string $id): bool
    {
        $id = $this->resolveAlias($id);

        return isset($this->instances[$id]) || isset($this->definitions[$id]);
    }

    // ---------------------------------------------------------------
    // Compilation
    // ---------------------------------------------------------------

    /**
     * Compiles all currently registered singleton/factory definitions
     * into a flat, reflection-free PHP file for fast production boot.
     * Autowired (unregistered) classes are resolved lazily as usual;
     * compilation optimizes the *registered* definition graph.
     */
    public function compile(string $outputFile, string $className = 'CompiledContainer'): void
    {
        (new ContainerCompiler($this))->compileTo($outputFile, $className);
    }

    /** @internal exposes definitions to the compiler */
    public function definitions(): array
    {
        return $this->definitions;
    }

    /** @internal exposes aliases to the compiler */
    public function aliasMap(): array
    {
        return $this->aliases;
    }

    /**
     * Loads a previously compiled container, using it to short-circuit
     * resolution for any service id it knows how to build. Falls back
     * to normal reflection-based resolution for everything else.
     */
    public function useCompiled(CompiledContainerInterface $compiled): static
    {
        $this->compiled = $compiled;

        return $this;
    }

    /**
     * Configures a PSR-14 compatible event dispatcher. When set, the
     * container dispatches ServiceResolving before, and ServiceResolved
     * after, every resolution -- in addition to the simpler
     * beforeResolving()/afterResolving() closure-based hooks.
     */
    public function setEventDispatcher(EventDispatcherInterface $dispatcher): static
    {
        $this->events = $dispatcher;

        return $this;
    }

    public function beforeResolving(\Closure $hook): static
    {
        $this->beforeResolveHooks[] = $hook;

        return $this;
    }

    public function afterResolving(\Closure $hook): static
    {
        $this->afterResolveHooks[] = $hook;

        return $this;
    }

    // ---------------------------------------------------------------
    // Resolution API
    // ---------------------------------------------------------------

    public function has(string $id): bool
    {
        $id = $this->resolveAlias($id);

        return isset($this->instances[$id])
            || isset($this->definitions[$id])
            || class_exists($id);
    }

    public function get(string $id): mixed
    {
        return $this->make($id);
    }

    public function make(string $id, array $parameters = []): mixed
    {
        $id = $this->resolveAlias($id);

        if ($this->compiled !== null && empty($parameters) && $this->compiled->canResolve($id)) {
            $result = $this->compiled->resolve($id, $this);

            foreach ($this->afterResolveHooks as $hook) {
                $hook($result, $id, $this);
            }

            return $result;
        }

        foreach ($this->beforeResolveHooks as $hook) {
            $hook($id, $this);
        }

        $this->events->dispatch(new ServiceResolving($id, $this));

        $definition = $this->definitions[$id] ?? null;

        if ($definition?->lazy === true) {
            return $this->makeLazy($id, $definition, $parameters);
        }

        $context = new ResolutionContext($this, $id, $parameters);
        $result = $this->pipeline->process($context);

        // Re-fetch the definition: instantiate() may have mutated it (e.g. via
        // #[Autoconfigure] applying a singleton lifetime) after this call began.
        $definition = $this->definitions[$id] ?? $definition;

        if ($definition !== null) {
            foreach ($definition->decorators as $decorator) {
                $result = $decorator($result, $this);
            }
        }

        if ($definition?->lifetime === Lifetime::Scoped && $this->activeScope !== null) {
            $this->scopedCache->set($this->activeScope, $id, $result);
        } elseif ($definition?->lifetime === Lifetime::Singleton || $definition?->lifetime === Lifetime::Scoped) {
            $this->instances[$id] = $result;
        }

        foreach ($this->afterResolveHooks as $hook) {
            $hook($result, $id, $this);
        }

        $this->events->dispatch(new ServiceResolved($id, $result, $this));

        return $result;
    }

    private function makeLazy(string $id, ServiceDefinition $definition, array $parameters): LazyProxy
    {
        return new LazyProxy(function () use ($id, $parameters): mixed {
            $context = new ResolutionContext($this, $id, $parameters);

            return $this->pipeline->process($context);
        });
    }

    public function call(\Closure|array|string $callable, array $parameters = []): mixed
    {
        $reflection = $this->reflectCallable($callable);
        $args = $this->resolveParameters($reflection->getParameters(), $parameters, $reflection->getName());

        return $callable(...$args);
    }

    // ---------------------------------------------------------------
    // Internal engine (used by pipeline stages)
    // ---------------------------------------------------------------

    /** @internal */
    public function getCachedInstance(string $id): ?object
    {
        if ($this->activeScope !== null) {
            $definition = $this->definitions[$id] ?? null;

            if ($definition?->lifetime === Lifetime::Scoped) {
                return $this->scopedCache->get($this->activeScope, $id);
            }
        }

        return $this->instances[$id] ?? null;
    }

    /** @internal */
    public function buildingStack(): array
    {
        return $this->buildingStack;
    }

    /** @internal */
    public function pushBuilding(string $id): void
    {
        $this->buildingStack[] = $id;
    }

    /** @internal */
    public function popBuilding(string $id): void
    {
        $key = array_search($id, $this->buildingStack, true);

        if ($key !== false) {
            unset($this->buildingStack[$key]);
        }
    }

    /** @internal */
    public function registerPartialInstance(string $id, object $instance): void
    {
        $this->partialInstances[$id] = $instance;
    }

    /** @internal */
    public function getPartialInstance(string $id): ?object
    {
        return $this->partialInstances[$id] ?? null;
    }

    /** @internal */
    public function instantiate(string $id, array $parameters = []): object
    {
        $definition = $this->definitions[$id] ?? null;
        $concrete = $definition?->concrete ?? $id;

        if ($concrete instanceof \Closure) {
            return $concrete($this, ...$parameters);
        }

        $class = $concrete;

        if (!class_exists($class)) {
            throw ServiceNotFoundException::for($id);
        }

        $reflection = new \ReflectionClass($class);

        $bindAttribute = $reflection->getAttributes(Bind::class)[0] ?? null;
        if ($bindAttribute !== null) {
            /** @var Bind $bind */
            $bind = $bindAttribute->newInstance();
            $class = $bind->implementation;
            $reflection = new \ReflectionClass($class);
        }

        if (!$reflection->isInstantiable()) {
            throw new InvalidServiceDefinitionException(
                sprintf('Cannot instantiate "%s": it is not instantiable (interface/abstract without binding).', $class)
            );
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            $instance = new $class();
        } else {
            $args = $this->resolveParameters($constructor->getParameters(), $parameters, $class);
            $instance = $reflection->newInstanceArgs($args);
        }

        foreach ($reflection->getAttributes(TagAttribute::class) as $tagAttribute) {
            /** @var TagAttribute $tag */
            $tag = $tagAttribute->newInstance();
            $this->tag($tag->name, $id);
        }

        $this->applyAutoconfiguration($reflection, $id);

        return $instance;
    }

    /**
     * Scans the interfaces and parent classes of the given reflection for
     * #[Autoconfigure] attributes and applies their tags/lifetime to the
     * concrete service being instantiated.
     */
    private function applyAutoconfiguration(\ReflectionClass $reflection, string $id): void
    {
        $sources = [...$reflection->getInterfaces(), ...array_filter([$reflection->getParentClass() ?: null])];

        foreach ($sources as $source) {
            foreach ($source->getAttributes(Autoconfigure::class) as $attribute) {
                /** @var Autoconfigure $config */
                $config = $attribute->newInstance();

                foreach ($config->tags as $tag) {
                    $this->tag($tag, $id);
                }

                if ($config->singleton && isset($this->definitions[$id])) {
                    $this->definitions[$id] = new ServiceDefinition(
                        $id,
                        $this->definitions[$id]->concrete,
                        Lifetime::Singleton,
                        $config->lazy || $this->definitions[$id]->lazy,
                        $this->definitions[$id]->decorators
                    );
                } elseif ($config->singleton && !isset($this->definitions[$id])) {
                    $this->definitions[$id] = new ServiceDefinition($id, $id, Lifetime::Singleton, $config->lazy);
                }
            }
        }
    }

    /** @internal */
    public function injectDependencies(object $instance): void
    {
        // Method-based post-construction injection (Service base class or duck-typed method)
        if (method_exists($instance, 'injectDependencies')) {
            $method = new \ReflectionMethod($instance, 'injectDependencies');

            if ($method->getNumberOfParameters() > 0) {
                $args = $this->resolveParameters($method->getParameters(), [], $instance::class);
                $method->invokeArgs($instance, $args);
            } else {
                $method->invoke($instance);
            }
        }

        // Property-based injection via #[Inject] and #[Autowire]
        $reflection = new \ReflectionClass($instance);

        foreach ($reflection->getProperties() as $property) {
            if ($property->isPromoted()) {
                // Promoted constructor properties are already set via constructor
                // injection. PHP also surfaces parameter-level attributes on the
                // corresponding ReflectionProperty, so skip to avoid double-writes
                // (and readonly violations) on properties already initialized.
                continue;
            }

            $autowireAttribute = $property->getAttributes(Autowire::class)[0] ?? null;

            if ($autowireAttribute !== null) {
                /** @var Autowire $autowire */
                $autowire = $autowireAttribute->newInstance();
                
                if ($autowire->isService()) {
                    $property->setValue($instance, $this->make($autowire->service));
                    continue;
                }

                if ($autowire->isEnv()) {
                    $property->setValue($instance, $autowire->resolveEnv());
                    continue;
                }

                if ($autowire->isValue()) {
                    $property->setValue($instance, $autowire->value);
                    continue;
                }
            }

            $injectAttribute = $property->getAttributes(Inject::class)[0] ?? null;

            if ($injectAttribute === null) {
                continue;
            }

            /** @var Inject $inject */
            $inject = $injectAttribute->newInstance();
            $type = $property->getType();
            $serviceId = $inject->id ?? ($type instanceof \ReflectionNamedType ? $type->getName() : null);

            if ($serviceId === null) {
                continue;
            }

                        $property->setValue($instance, $this->make($serviceId));
        }
    }

    // ---------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------

    private function resolveAlias(string $id): string
    {
        $seen = [];

        while (true) {
            if ($this->environmentAliases->has($id) && !isset($seen[$id])) {
                $seen[$id] = true;
                $target = $this->environmentAliases->resolve($id, $this->environment);

                if ($target !== null) {
                    $id = $target;
                    continue;
                }
            }

            if (isset($this->aliases[$id]) && !isset($seen[$id])) {
                $seen[$id] = true;
                $id = $this->aliases[$id];
                continue;
            }

            break;
        }

        return $id;
    }

    /** @param array<\ReflectionParameter> $parameters */
    private function resolveParameters(array $parameters, array $provided, string $context): array
    {
        $args = [];

        foreach ($parameters as $parameter) {
            $name = $parameter->getName();

            if (array_key_exists($name, $provided)) {
                $args[] = $provided[$name];
                continue;
            }

            $autowireAttribute = $parameter->getAttributes(Autowire::class)[0] ?? null;

            if ($autowireAttribute !== null) {
                /** @var Autowire $autowire */
                $autowire = $autowireAttribute->newInstance();

                if ($autowire->isService()) {
                    $args[] = $this->make($autowire->service);
                    continue;
                }

                if ($autowire->isEnv()) {
                    $args[] = $autowire->resolveEnv();
                    continue;
                }

                if ($autowire->isValue()) {
                    $args[] = $autowire->value;
                    continue;
                }
            }

            $injectAttribute = $parameter->getAttributes(Inject::class)[0] ?? null;
            $lazyAttribute = $parameter->getAttributes(Lazy::class)[0] ?? null;

            $type = $parameter->getType();
            $typeName = $type instanceof \ReflectionNamedType && !$type->isBuiltin() ? $type->getName() : null;

            $serviceId = $injectAttribute !== null
                ? ($injectAttribute->newInstance()->id ?? $typeName)
                : $typeName;

            if ($serviceId !== null) {
                $this->graph->addEdge($context, $serviceId);

                if ($this->contextualBindings->has($context, $serviceId)) {
                    $contextual = $this->contextualBindings->get($context, $serviceId);
                    $args[] = $contextual instanceof \Closure ? $contextual($this) : $this->make($contextual);
                    continue;
                }

                if ($lazyAttribute !== null) {
                    $args[] = new LazyProxy(fn () => $this->make($serviceId));
                    continue;
                }

                if ($this->has($serviceId)) {
                    $args[] = $this->make($serviceId);
                    continue;
                }
            }

            if ($parameter->isDefaultValueAvailable()) {
                $args[] = $parameter->getDefaultValue();
                continue;
            }

            if ($parameter->allowsNull()) {
                $args[] = null;
                continue;
            }

            throw CannotResolveParameterException::for($context, $name, $typeName ?? '');
        }

        return $args;
    }

    private function reflectCallable(\Closure|array|string $callable): \ReflectionFunctionAbstract
    {
        if ($callable instanceof \Closure) {
            return new \ReflectionFunction($callable);
        }

        if (is_array($callable)) {
            return new \ReflectionMethod($callable[0], $callable[1]);
        }

        if (str_contains($callable, '::')) {
            return new \ReflectionMethod($callable);
        }

        return new \ReflectionFunction($callable);
    }

    public function dependencyGraph(): DependencyGraph
    {
        return $this->graph;
    }
}
