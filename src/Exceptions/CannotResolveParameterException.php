<?php

declare(strict_types=1);

namespace Aicrion\Container\Exceptions;

final class CannotResolveParameterException extends ContainerException
{
    public static function for(string $class, string $parameter, string $type = ''): self
    {
        return new self(sprintf(
            "Cannot resolve parameter \"$%s\" of %s%s.\n" .
            "Fix: provide a default value, bind the type in the container, or pass it explicitly via make().",
            $parameter,
            $class,
            $type !== '' ? sprintf(' (expected type: %s)', $type) : ''
        ));
    }
}
