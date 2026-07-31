<?php

declare(strict_types=1);

namespace Aicrion\Container;

/**
 * An opaque token representing a resolution scope (e.g. one HTTP
 * request, one queue job, one CLI command run). Pass the same Scope
 * instance to Container::withScope() to share scoped-lifetime services
 * across resolutions; once the Scope object is garbage collected,
 * its cached services are released automatically via WeakMap.
 */
final class Scope
{
    public function __construct(
        public readonly string $label = 'default'
    ) {}
}
