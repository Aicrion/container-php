<?php

declare(strict_types=1);

namespace Aicrion\Container;

use Psr\Container\ContainerInterface as PsrContainerInterface;

interface ContainerInterface extends PsrContainerInterface
{
    public function singleton(string $id, \Closure|string|null $concrete = null): static;

    public function factory(string $id, \Closure|string|null $concrete = null): static;

    public function bind(string $id, \Closure|string|null $concrete = null): static;

    public function alias(string $alias, string $id): static;

    public function tag(string $tag, string ...$ids): static;

    public function tagged(string $tag): array;

    public function extend(string $id, \Closure $decorator): static;

    public function instance(string $id, object $instance): static;

    public function has(string $id): bool;

    public function get(string $id): mixed;

    public function make(string $id, array $parameters = []): mixed;

    public function call(\Closure|array|string $callable, array $parameters = []): mixed;

    public function reset(string $id): static;
}
