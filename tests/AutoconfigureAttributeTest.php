<?php

declare(strict_types=1);

namespace Aicrion\Container\Tests;

use Aicrion\Container\Container;
use PHPUnit\Framework\TestCase;

final class AutoconfigureAttributeTest extends TestCase
{
    public function test_autoconfigure_applies_tag_from_interface(): void
    {
        $container = new Container();
        $container->bind(AutoconfiguredPaymentListener::class);

        $container->make(AutoconfiguredPaymentListener::class);

        $tagged = $container->tagged('event_listener');

        $this->assertCount(1, $tagged);
        $this->assertInstanceOf(AutoconfiguredPaymentListener::class, $tagged[0]);
    }

    public function test_autoconfigure_applies_singleton_lifetime(): void
    {
        $container = new Container();
        $container->bind(AutoconfiguredPaymentListener::class);

        $first = $container->make(AutoconfiguredPaymentListener::class);
        $second = $container->make(AutoconfiguredPaymentListener::class);

        $this->assertSame($first, $second);
    }
}
