<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline;

interface Stage
{
    /**
     * @param ResolutionContext $context
     * @param \Closure(ResolutionContext): mixed $next
     */
    public function handle(ResolutionContext $context, \Closure $next): mixed;
}
