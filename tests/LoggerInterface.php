<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

interface LoggerInterface
{
    public function log(string $message): string;
}
