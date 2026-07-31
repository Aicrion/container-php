<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

/**
 * Declared on an interface or abstract class to automatically apply
 * configuration (tags, lifetime) to every concrete class implementing
 * or extending it, without manually tagging each implementation.
 *
 * @example
 *   #[Autoconfigure(tags: ['event_listener'], singleton: true)]
 *   interface ListenerInterface {}
 *
 *   // PaymentListener automatically receives the 'event_listener' tag
 *   // and is registered as a singleton the first time it is resolved.
 *   final class PaymentListener implements ListenerInterface {}
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class Autoconfigure
{
    /**
     * @param array<string> $tags
     */
    public function __construct(
        public readonly array $tags = [],
        public readonly bool $singleton = false,
        public readonly bool $lazy = false,
    ) {}
}
