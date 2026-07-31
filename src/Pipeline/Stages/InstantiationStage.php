<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline\Stages;

use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stage;

use Aicrion\Container\Exceptions\CircularDependencyException;

/**
 * Instantiates the concrete class, registering it in the "building" stack
 * so circular dependencies can be detected and resolved via post-construction
 * injection instead of failing hard.
 */
final class InstantiationStage implements Stage
{
    public function handle(ResolutionContext $context, \Closure $next): mixed
    {
        if (in_array($context->id, $context->container->buildingStack(), true)) {
            $partial = $context->container->getPartialInstance($context->id);

            if ($partial !== null) {
                $context->instance = $partial;

                return $context->instance;
            }

            throw CircularDependencyException::forChain([
                ...$context->container->buildingStack(),
                $context->id,
            ]);
        }

        $context->container->pushBuilding($context->id);

        try {
            $context->instance = $context->container->instantiate($context->id, $context->parameters);
            $context->container->registerPartialInstance($context->id, $context->instance);

            return $next($context);
        } finally {
            $context->container->popBuilding($context->id);
        }
    }
}
