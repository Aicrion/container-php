<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline\Stages;

use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stage;

/**
 * Performs post-construction injection: calls injectDependencies() on
 * services extending the base Service class (or any object exposing
 * that method), resolving its parameters from the container.
 */
final class InjectionStage implements Stage
{
    public function handle(ResolutionContext $context, \Closure $next): mixed
    {
        if ($context->instance !== null) {
            $context->container->injectDependencies($context->instance);
        }

        return $next($context);
    }
}
