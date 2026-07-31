<?php

declare(strict_types=1);

namespace Aicrion\Container\Pipeline;

/**
 * A simple, extensible middleware pipeline used to resolve services.
 * Stages run in order: cache check -> instantiation -> injection -> lifecycle.
 * Custom stages can be appended by consumers of the container.
 */
final class Pipeline
{
    /** @var array<Stage> */
    private array $stages = [];

    public function pipe(Stage $stage): static
    {
        $this->stages[] = $stage;

        return $this;
    }

    /** @param array<Stage> $stages */
    public function through(array $stages): static
    {
        foreach ($stages as $stage) {
            $this->pipe($stage);
        }

        return $this;
    }

    public function process(ResolutionContext $context): mixed
    {
        $pipeline = array_reduce(
            array_reverse($this->stages),
            static function (\Closure $next, Stage $stage): \Closure {
                return static function (ResolutionContext $context) use ($stage, $next): mixed {
                    return $stage->handle($context, $next);
                };
            },
            static fn (ResolutionContext $context): mixed => $context->instance
        );

        return $pipeline($context);
    }
}
