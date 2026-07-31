<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Autoconfigure;

#[Autoconfigure(tags: ['event_listener'], singleton: true)]
interface AutoconfiguredListenerInterface
{
}
