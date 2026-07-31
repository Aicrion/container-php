<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Attributes\Inject;

final class WithInjectAttribute
{
    #[Inject]
    public Database $database;
}
