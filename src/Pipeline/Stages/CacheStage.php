<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline\Stages;

use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stage;

/**
 * Returns a cached singleton/scoped instance if one already exists,
 * short-circuiting the rest of the pipeline.
 */
final class CacheStage implements Stage
{
    public function handle(ResolutionContext $context, \Closure $next): mixed
    {
        $cached = $context->container->getCachedInstance($context->id);

        if ($cached !== null) {
            $context->resolvedFromCache = true;
            $context->instance = $cached;

            return $context->instance;
        }

        return $next($context);
    }
}
