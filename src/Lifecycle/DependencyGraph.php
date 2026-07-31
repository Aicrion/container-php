<?php

declare(strict_types=1);

namespace Aicrion\Container\Lifecycle;

/**
 * Tracks resolved dependency edges for introspection/debugging,
 * e.g. dumping a full dependency graph of the application.
 */
final class DependencyGraph
{
    /** @var array<string, array<string>> */
    private array $edges = [];

    public function addEdge(string $from, string $to): void
    {
        $this->edges[$from][] = $to;
    }

    /** @return array<string, array<string>> */
    public function toArray(): array
    {
        return $this->edges;
    }

    public function toDot(): string
    {
        $lines = ["digraph Dependencies {"];

        foreach ($this->edges as $from => $tos) {
            foreach ($tos as $to) {
                $lines[] = sprintf('  "%s" -> "%s";', $from, $to);
            }
        }

        $lines[] = "}";

        return implode("\n", $lines);
    }
}
