<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

final class UserService
{
    public function __construct(
        public readonly Database $database
    ) {}
}
