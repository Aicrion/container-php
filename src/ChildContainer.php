<?php

declare(strict_types=1);

namespace Aicrion\Container;

/**
 * A child container that inherits definitions from its parent but can
 * override bindings within its own scope without mutating the parent.
 *
 * Resolution order: check local overrides first, then delegate to the
 * parent container for anything not explicitly overridden locally.
 */
final class ChildContainer implements ContainerInterface
{
    private Container $local;

    public function __construct(
        private readonly ContainerInterface $parent
    ) {
        $this->local = new Container();
    }

    public function singleton(string $id, \Closure|string|null $concrete = null): static
    {
        $this->local->singleton($id, $concrete);

        return $this;
    }

    public function factory(string $id, \Closure|string|null $concrete = null): static
    {
        $this->local->factory($id, $concrete);

        return $this;
    }

    public function bind(string $id, \Closure|string|null $concrete = null): static
    {
        $this->local->bind($id, $concrete);

        return $this;
    }

    public function alias(string $alias, string $id): static
    {
        $this->local->alias($alias, $id);

        return $this;
    }

    public function tag(string $tag, string ...$ids): static
    {
        $this->local->tag($tag, ...$ids);

        return $this;
    }

    public function tagged(string $tag): array
    {
        return array_merge($this->parent->tagged($tag), $this->local->tagged($tag));
    }

    public function extend(string $id, \Closure $decorator): static
    {
        if ($this->local->has($id)) {
            $this->local->extend($id, $decorator);
        } else {
            $this->parent->extend($id, $decorator);
        }

        return $this;
    }

    public function instance(string $id, object $instance): static
    {
        $this->local->instance($id, $instance);

        return $this;
    }

    public function has(string $id): bool
    {
        return $this->local->has($id) || $this->parent->has($id);
    }

    public function get(string $id): mixed
    {
        return $this->make($id);
    }

    public function make(string $id, array $parameters = []): mixed
    {
        if ($this->local->hasOwnDefinition($id)) {
            return $this->local->make($id, $parameters);
        }

        return $this->parent->make($id, $parameters);
    }

    public function call(\Closure|array|string $callable, array $parameters = []): mixed
    {
        return $this->local->call($callable, $parameters);
    }

    public function reset(string $id): static
    {
        $this->local->reset($id);
        $this->parent->reset($id);

        return $this;
    }

    public function parent(): ContainerInterface
    {
        return $this->parent;
    }

    public function createChild(): ChildContainer
    {
        return new ChildContainer($this);
    }
}
