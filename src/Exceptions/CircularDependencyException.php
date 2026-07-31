<?php

declare(strict_types=1);

namespace Aicrion\Container\Exceptions;

final class CircularDependencyException extends ContainerException
{
    public static function forChain(array $chain): self
    {
        $graph = implode(' -> ', $chain);

        return new self(sprintf(
            "Circular dependency detected: %s\n" .
            "Fix: break the cycle by using post-construction injection (injectDependencies())\n" .
            "on one of the services in the chain, or use a #[Lazy] dependency to defer resolution.",
            $graph
        ));
    }
}
