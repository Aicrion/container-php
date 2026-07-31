<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_PARAMETER | \Attribute::TARGET_PROPERTY)]
final class Lazy
{
}
