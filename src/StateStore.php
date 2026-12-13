<?php

declare(strict_types=1);

namespace FrnlLV;

final class StateStore
{
    /** @var array<string, mixed> */
    private array $state = [];

    public function set(string $key, mixed $value): void
    {
        $this->state[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->state[$key] ?? $default;
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        return $this->state;
    }
}
