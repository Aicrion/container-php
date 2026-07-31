<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

final class AlternateLoggerForChild implements LoggerInterface
{
    public function log(string $message): string
    {
        return "child: {$message}";
    }
}
