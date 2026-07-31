<?php

declare(strict_types=1);

namespace Aicrion\Container\Exceptions;

use Psr\Container\NotFoundExceptionInterface;

final class ServiceNotFoundException extends ContainerException implements NotFoundExceptionInterface
{
    public static function for(string $id): self
    {
        return new self(sprintf(
            "Cannot resolve service \"%s\": it is not registered in the container and could not be auto-resolved.\n" .
            "Fix: register it via \$container->bind('%s', ...) or ensure the class exists and is instantiable.",
            $id,
            $id
        ));
    }
}
