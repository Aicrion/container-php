<?php

declare(strict_types=1);

namespace Aicrion\Container\Events;

/**
 * No-op dispatcher used when no PSR-14 dispatcher is configured,
 * so the container can unconditionally dispatch events internally.
 */
final class NullEventDispatcher implements EventDispatcherInterface
{
    public function dispatch(object $event): object
    {
        return $event;
    }
}
