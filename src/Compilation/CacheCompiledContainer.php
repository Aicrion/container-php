<?php

declare(strict_types=1);

namespace Aicrion\Container\Compilation;

use Aicrion\Container\Container;
use Psr\SimpleCache\CacheInterface;

/**
 * A CompiledContainerInterface implementation backed by any PSR-16
 * cache (Redis, APCu, Memcached, etc.) instead of a static PHP file.
 * Useful when filesystem compilation isn't desirable (e.g. serverless,
 * read-only containers) but you still want to skip reflection cost.
 *
 * The cache stores resolved *instances* for cacheable (stateless or
 * singleton) definitions, keyed by service id, with a configurable TTL.
 */
final class CacheCompiledContainer implements CompiledContainerInterface
{
    public function __construct(
        private readonly CacheInterface $cache,
        private readonly array $cacheableIds,
        private readonly ?int $ttl = null,
        private readonly string $prefix = 'aicrion_container_'
    ) {}

    public function canResolve(string $id): bool
    {
        return in_array($id, $this->cacheableIds, true);
    }

    public function resolve(string $id, Container $container): mixed
    {
        $key = $this->cacheKey($id);
        $cached = $this->cache->get($key);

        if ($cached !== null) {
            return $cached;
        }

        $instance = $container->instantiate($id);
        $this->cache->set($key, $instance, $this->ttl);

        return $instance;
    }

    public function invalidate(string $id): void
    {
        $this->cache->delete($this->cacheKey($id));
    }

    public function invalidateAll(): void
    {
        foreach ($this->cacheableIds as $id) {
            $this->invalidate($id);
        }
    }

    private function cacheKey(string $id): string
    {
        return $this->prefix . md5($id);
    }
}
