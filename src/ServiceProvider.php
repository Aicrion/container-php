<?php

declare(strict_types=1);

namespace Aicrion\Container;

/**
 * Base class for grouping related service registrations into a
 * reusable, shippable module (e.g. aicrion/container-doctrine).
 *
 * Lifecycle:
 *   1. register() - bind services, aliases, tags. Must not resolve
 *      other services yet (they may not be registered).
 *   2. boot()      - runs after ALL providers have been registered,
 *      safe to resolve dependencies here.
 */
abstract class ServiceProvider
{
    public function __construct(
        protected readonly Container $container
    ) {}

    /**
     * Register bindings, aliases, and tags on the container.
     * Avoid resolving services here — other providers may not have
     * registered their bindings yet.
     */
    abstract public function register(): void;

    /**
     * Runs after every provider's register() has completed.
     * Safe to resolve services and wire cross-provider dependencies here.
     */
    public function boot(): void
    {
        // no-op by default
    }
}
