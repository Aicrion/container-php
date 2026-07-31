<?php

declare(strict_types=1);

namespace Aicrion\Container\Events;

/**
 * Minimal PSR-14-compatible dispatcher contract. Any PSR-14
 * EventDispatcherInterface implementation satisfies this by
 * structural compatibility (same single dispatch(object) method).
 */
interface EventDispatcherInterface
{
    public function dispatch(object $event): object;
}
