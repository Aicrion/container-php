<?php

declare(strict_types=1);

namespace Aicrion\Container\Console;

use Aicrion\Container\Container;
use Aicrion\Container\Exceptions\ContainerException;

/**
 * Dry-run resolves every registered definition (and, optionally, an
 * explicit list of extra class names) to catch missing bindings,
 * unresolvable parameters, or circular dependency issues at CI time
 * instead of at runtime in production.
 */
final class LintCommand
{
    public function __construct(
        private readonly Container $container
    ) {}

    /**
     * @param array<string> $extraIds additional service ids to check
     *                                 beyond the registered definitions
     * @return array<string, string> map of service id => error message,
     *                                 empty if everything resolved cleanly
     */
    public function check(array $extraIds = []): array
    {
        $failures = [];
        $ids = array_unique([...array_keys($this->container->definitions()), ...$extraIds]);

        foreach ($ids as $id) {
            try {
                $this->container->make($id);
            } catch (ContainerException $exception) {
                $failures[$id] = $exception->getMessage();
            }
        }

        return $failures;
    }

    public function run(array $argv): int
    {
        $extraIds = array_slice($argv, 1);
        $failures = $this->check($extraIds);

        if ($failures === []) {
            fwrite(STDOUT, 'All services resolved successfully.' . PHP_EOL);

            return 0;
        }

        foreach ($failures as $id => $message) {
            fwrite(STDERR, sprintf('[FAIL] %s: %s%s', $id, $message, PHP_EOL));
        }

        fwrite(STDERR, sprintf('%d service(s) failed to resolve.%s', count($failures), PHP_EOL));

        return 1;
    }
}
