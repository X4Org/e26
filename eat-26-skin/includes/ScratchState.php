<?php

declare(strict_types=1);

namespace Eat26Skin;

final class ScratchState
{
    /** @var array<string, mixed> */
    private $data = [];

    /** @var bool */
    private $destroyed = false;

    /**
     * @param mixed $value
     */
    public function set(string $key, $value): void
    {
        $this->destroyed = false;
        $this->data[$key] = $value;
    }

    /**
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function destroy(): void
    {
        $this->data = [];
        $this->destroyed = true;
    }

    public function isDestroyed(): bool
    {
        return $this->destroyed && $this->data === [];
    }
}
