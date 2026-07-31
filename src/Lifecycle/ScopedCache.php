<?php

declare(strict_types=1);

namespace Aicrion\Container\Lifecycle;

/**
 * Stores scoped-lifetime service instances using a WeakMap keyed by an
 * opaque scope token object. When the scope token is garbage collected
 * (e.g. end of a request), all cached instances for that scope are
 * automatically released without requiring an explicit reset() call.
 */
final class ScopedCache
{
    /** @var \WeakMap<object, array<string, object>> */
    private \WeakMap $storage;

    public function __construct()
    {
        $this->storage = new \WeakMap();
    }

    public function get(object $scope, string $id): ?object
    {
        return $this->storage[$scope][$id] ?? null;
    }

    public function set(object $scope, string $id, object $instance): void
    {
        $bucket = $this->storage[$scope] ?? [];
        $bucket[$id] = $instance;
        $this->storage[$scope] = $bucket;
    }

    public function forget(object $scope, string $id): void
    {
        if (!isset($this->storage[$scope])) {
            return;
        }

        $bucket = $this->storage[$scope];
        unset($bucket[$id]);
        $this->storage[$scope] = $bucket;
    }

    public function clearScope(object $scope): void
    {
        unset($this->storage[$scope]);
    }
}
