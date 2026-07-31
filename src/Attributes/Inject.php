<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_PARAMETER)]
final class Inject
{
    public function __construct(
        public readonly ?string $id = null
    ) {}
}
