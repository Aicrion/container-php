<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline\Stages;

use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stage;

use Aicrion\Container\Service;

/**
 * Marks the service ready, triggering onReady() exactly once,
 * after all constructor and post-construction injection has completed.
 */
final class LifecycleStage implements Stage
{
    public function handle(ResolutionContext $context, \Closure $next): mixed
    {
        if ($context->instance instanceof Service) {
            $context->instance->markReady();
        }

        $result = $next($context);

        return $result ?? $context->instance;
    }
}
