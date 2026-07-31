<?php

declare(strict_types=1);

namespace Aicrion\Container;

/**
 * Manages the two-phase service provider lifecycle: all providers are
 * registered first, then booted, guaranteeing cross-provider
 * dependencies are safe to resolve inside boot().
 */
final class ServiceProviderRegistry
{
    /** @var array<ServiceProvider> */
    private array $providers = [];

    private bool $booted = false;

    public function __construct(
        private readonly Container $container
    ) {}

    /** @param class-string<ServiceProvider>|ServiceProvider $provider */
    public function add(string|ServiceProvider $provider): static
    {
        $instance = is_string($provider) ? new $provider($this->container) : $provider;
        $this->providers[] = $instance;
        $instance->register();

        return $this;
    }

    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        foreach ($this->providers as $provider) {
            $provider->boot();
        }

        $this->booted = true;
    }

    public function isBooted(): bool
    {
        return $this->booted;
    }

    /** @return array<ServiceProvider> */
    public function all(): array
    {
        return $this->providers;
    }
}
