<?php

declare(strict_types=1);

namespace Aicrion\Container\Attributes;

/**
 * Overrides default type-hint based resolution for a specific
 * constructor/method parameter or property.
 *
 * Supports three modes:
 *  - service: resolve a specific service id instead of the type-hint
 *  - value:   inject a literal scalar/array value directly
 *  - env:     inject the value of an environment variable (with optional %default%)
 *
 * @example
 *   public function __construct(
 *       #[Autowire(service: 'legacy.logger')] private LoggerInterface $logger,
 *       #[Autowire(env: 'DATABASE_URL')] private string $dsn,
 *       #[Autowire(value: 3600)] private int $ttl,
 *   ) {}
 */
#[\Attribute(\Attribute::TARGET_PARAMETER | \Attribute::TARGET_PROPERTY)]
final class Autowire
{
    public function __construct(
        public readonly ?string $service = null,
        public readonly mixed $value = null,
        public readonly ?string $env = null,
        public readonly mixed $default = null,
    ) {}

    public function isService(): bool
    {
        return $this->service !== null;
    }

    public function isEnv(): bool
    {
        return $this->env !== null;
    }

    public function isValue(): bool
    {
        return $this->value !== null;
    }

    public function resolveEnv(): mixed
    {
        $value = getenv($this->env);

        if ($value === false) {
            return $this->default;
        }

        return $value;
    }
}
