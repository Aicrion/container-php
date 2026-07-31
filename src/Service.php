<?php

declare(strict_types=1);

namespace Aicrion\Container;

/**
 * Base class for services participating in the container lifecycle.
 *
 * Lifecycle order:
 *  1. instantiate()        - object created via constructor
 *  2. injectDependencies() - post-construction dependency injection (breaks circular refs)
 *  3. onReady()             - called once all dependencies (constructor + post-construction) are set
 *
 * Note: injectDependencies() is intentionally NOT declared here with a
 * fixed signature. Subclasses are free to declare it with whatever
 * typed parameters they need (e.g. `injectDependencies(Logger $logger)`),
 * since PHP's inheritance rules forbid a child method from adding new
 * required parameters not present on the parent. The container detects
 * and calls this method via reflection (see Container::injectDependencies()),
 * so it works correctly whether or not it is declared, and regardless
 * of its parameter list.
 *
 * @method void injectDependencies(...$dependencies) Optional post-construction injection hook.
 */
abstract class Service
{
    private bool $ready = false;

    /**
     * Called once after constructor injection AND injectDependencies()
     * (if defined by the subclass) have both completed. Use it to
     * validate dependencies, register listeners, warm caches, etc.
     */
    public function onReady(): void
    {
        // no-op by default
    }

    /**
     * @internal invoked by the container only
     */
    public function markReady(): void
    {
        if ($this->ready) {
            return;
        }
        $this->ready = true;
        $this->onReady();
    }

    public function isReady(): bool
    {
        return $this->ready;
    }
}
