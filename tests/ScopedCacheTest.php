<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

use Aicrion\Container\Scope;

final class ScopedCacheTest extends TestCase
{
    public function test_scoped_service_is_shared_within_scope(): void
    {
        $container = new Container();
        $container->scoped(Database::class);

        $scope = new Scope('request-1');

        [$first, $second] = $container->withScope($scope, function (Container $c) {
            return [$c->make(Database::class), $c->make(Database::class)];
        });

        $this->assertSame($first, $second);
    }

    public function test_different_scopes_get_different_instances(): void
    {
        $container = new Container();
        $container->scoped(Database::class);

        $a = $container->withScope(new Scope('a'), fn (Container $c) => $c->make(Database::class));
        $b = $container->withScope(new Scope('b'), fn (Container $c) => $c->make(Database::class));

        $this->assertNotSame($a, $b);
    }
}
