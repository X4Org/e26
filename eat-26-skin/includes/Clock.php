<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Clock
{
    /** @var \DateTimeImmutable */
    private $now;

    public function __construct(\DateTimeImmutable $now)
    {
        $this->now = $now;
    }

    public static function system(): self
    {
        return new self(new \DateTimeImmutable('now'));
    }

    public function now(): \DateTimeImmutable
    {
        return $this->now;
    }
}
