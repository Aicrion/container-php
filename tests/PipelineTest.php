<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Pipeline\Pipeline;
use Aicrion\Container\Pipeline\ResolutionContext;
use Aicrion\Container\Pipeline\Stage;

final class PipelineTest extends TestCase
{
    public function test_custom_stage_can_be_added_to_pipeline(): void
    {
        $container = new Container();
        $pipeline = new Pipeline();

        $stage = new class implements Stage {
            public function handle(ResolutionContext $context, \Closure $next): mixed
            {
                $context->instance = 'stage-ran';

                return $next($context);
            }
        };

        $pipeline->pipe($stage);
        $context = new ResolutionContext($container, 'test.id');

        $this->assertSame('stage-ran', $pipeline->process($context));
    }
}
